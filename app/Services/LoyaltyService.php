<?php

namespace App\Services;

use App\Models\CustomerMembership;
use App\Models\LoyaltyTransaction;
use App\Models\MembershipTier;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LoyaltyService
{
    public function membershipFor(User $user): CustomerMembership
    {
        $tier = MembershipTier::where('is_active', true)->orderBy('rank')->firstOrFail();

        return $user->membership()->firstOrCreate([], ['membership_tier_id' => $tier->id, 'joined_at' => now()]);
    }

    public function rewardPaidOrder(Order $order): ?LoyaltyTransaction
    {
        if (! $order->user_id || LoyaltyTransaction::where('order_id', $order->id)->where('type', 'earn')->exists()) {
            return null;
        }

        return DB::transaction(function () use ($order): LoyaltyTransaction {
            if (LoyaltyTransaction::where('order_id', $order->id)->where('type', 'earn')->lockForUpdate()->exists()) {
                return LoyaltyTransaction::where('order_id', $order->id)->where('type', 'earn')->firstOrFail();
            }
            $membership = $this->membershipFor($order->user)->load('tier');
            $membership = CustomerMembership::whereKey($membership->id)->lockForUpdate()->firstOrFail()->load('tier');
            $points = max(1, (int) floor(($order->total / 10000) * (float) $membership->tier->point_multiplier));
            $membership->increment('points', $points);
            $membership->increment('lifetime_spend', $order->total);
            $membership->increment('yearly_spend', $order->total);
            $membership->increment('total_orders');
            $membership->refresh();
            $eligible = MembershipTier::where('is_active', true)->where('minimum_spend', '<=', $membership->lifetime_spend)->where('minimum_orders', '<=', $membership->total_orders)->orderByDesc('rank')->first();
            if ($eligible && $eligible->rank > $membership->tier->rank) {
                $membership->update(['membership_tier_id' => $eligible->id, 'upgraded_at' => now()]);
            }

            return LoyaltyTransaction::create(['customer_membership_id' => $membership->id, 'user_id' => $membership->user_id, 'order_id' => $order->id, 'type' => 'earn', 'points' => $points, 'balance_after' => $membership->points, 'description' => 'Tích điểm đơn hàng '.$order->order_code, 'metadata' => ['order_total' => $order->total]]);
        }, 3);
    }
}
