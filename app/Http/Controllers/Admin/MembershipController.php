<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerMembership;
use App\Models\LoyaltyTransaction;
use App\Models\MembershipTier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MembershipController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.memberships.index', [
            'tiers' => MembershipTier::withCount('memberships')->orderBy('rank')->get(),
            'memberships' => CustomerMembership::with(['user:id,name,email,phone', 'tier'])->when($request->filled('q'), fn ($q) => $q->whereHas('user', fn ($u) => $u->where('name', 'like', '%'.$request->string('q').'%')->orWhere('phone', 'like', '%'.$request->string('q').'%')))->latest('lifetime_spend')->paginate(20)->withQueryString(),
        ]);
    }

    public function updateTier(Request $request, MembershipTier $tier): RedirectResponse
    {
        $data = $request->validate([
            'minimum_spend' => ['required', 'integer', 'min:0'], 'minimum_orders' => ['required', 'integer', 'min:0'], 'point_multiplier' => ['required', 'numeric', 'min:0.1', 'max:10'],
            'discount_percent' => ['required', 'numeric', 'min:0', 'max:100'], 'benefits_text' => ['nullable', 'string', 'max:2000'], 'free_shipping' => ['nullable', 'boolean'], 'priority_support' => ['nullable', 'boolean'], 'is_active' => ['nullable', 'boolean'],
        ]);
        $benefitsText = $data['benefits_text'] ?? '';
        unset($data['benefits_text']);
        $tier->update([...$data, 'benefits' => array_values(array_filter(preg_split('/\r\n|\r|\n/', $benefitsText))), 'free_shipping' => $request->boolean('free_shipping'), 'priority_support' => $request->boolean('priority_support'), 'is_active' => $request->boolean('is_active')]);

        return back()->with('success', 'Quyền lợi hạng thành viên đã được cập nhật.');
    }

    public function adjustPoints(Request $request, CustomerMembership $membership): RedirectResponse
    {
        $data = $request->validate(['points' => ['required', 'integer', 'between:-100000,100000'], 'description' => ['required', 'string', 'max:255']]);
        DB::transaction(function () use ($membership, $data): void {
            $membership->lockForUpdate();
            $balance = max(0, $membership->points + $data['points']);
            $actual = $balance - $membership->points;
            $membership->update(['points' => $balance]);
            LoyaltyTransaction::create(['customer_membership_id' => $membership->id, 'user_id' => $membership->user_id, 'type' => 'adjustment', 'points' => $actual, 'balance_after' => $balance, 'description' => $data['description'], 'metadata' => ['staff_id' => auth()->id()]]);
        });

        return back()->with('success', 'Điểm thành viên đã được điều chỉnh.');
    }
}
