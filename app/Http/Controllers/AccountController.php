<?php

namespace App\Http\Controllers;

use App\Models\MembershipTier;
use App\Models\Order;
use App\Services\LoyaltyService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->withCount('items')
            ->latest('id')
            ->paginate(10);

        return view('account.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $order->load(['items', 'payments']);

        return view('account.show', compact('order'));
    }

    public function membership(Request $request, LoyaltyService $loyaltyService): View
    {
        $membership = $loyaltyService->membershipFor($request->user())->load(['tier', 'transactions']);

        return view('account.membership', [
            'membership' => $membership,
            'tiers' => MembershipTier::where('is_active', true)->orderBy('rank')->get(),
        ]);
    }
}
