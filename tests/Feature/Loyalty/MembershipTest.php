<?php

namespace Tests\Feature\Loyalty;

use App\Enums\PaymentStatus;
use App\Models\MembershipTier;
use App\Models\Order;
use App\Models\User;
use App\Services\LoyaltyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_paid_order_awards_points_upgrades_tier_and_is_idempotent(): void
    {
        MembershipTier::factory()->create(['name' => 'Member', 'slug' => 'member', 'rank' => 1, 'minimum_spend' => 0, 'minimum_orders' => 0]);
        $gold = MembershipTier::factory()->create(['name' => 'Gold', 'slug' => 'gold', 'rank' => 2, 'minimum_spend' => 1000000, 'minimum_orders' => 1]);
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['total' => 1500000, 'payment_status' => PaymentStatus::Paid]);
        $service = app(LoyaltyService::class);

        $service->rewardPaidOrder($order);
        $service->rewardPaidOrder($order);

        $membership = $user->membership()->firstOrFail();
        $this->assertSame($gold->id, $membership->membership_tier_id);
        $this->assertSame(150, $membership->points);
        $this->assertSame(1, $membership->transactions()->count());
    }
}
