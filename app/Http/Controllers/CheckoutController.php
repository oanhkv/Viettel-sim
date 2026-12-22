<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrderAction;
use App\Enums\FulfillmentType;
use App\Enums\PaymentMethod;
use App\Enums\SimStatus;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\Warehouse;
use App\Services\CartService;
use App\Services\Payments\PaymentManager;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;

class CheckoutController extends Controller
{
    public function create(CartService $cart): View|RedirectResponse
    {
        if ($cart->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống.');
        }

        $user = auth()->user();

        $items = $cart->items();
        $subtotal = (int) $items->sum('price');
        $hasEsims = $items->contains(fn ($sim): bool => $sim->sim_type->isEsim());
        $hasPhysicalSims = $items->contains(fn ($sim): bool => ! $sim->sim_type->isEsim());
        $fulfillmentType = match (true) {
            $hasEsims && $hasPhysicalSims => FulfillmentType::Mixed,
            $hasEsims => FulfillmentType::Esim,
            default => FulfillmentType::Physical,
        };
        $address = $user?->addresses()->orderByDesc('is_default')->latest('id')->first();

        return view('checkout.create', [
            'items' => $items,
            'subtotal' => $subtotal,
            'user' => $user,
            'address' => $address,
            'hasEsims' => $hasEsims,
            'hasPhysicalSims' => $hasPhysicalSims,
            'fulfillmentType' => $fulfillmentType,
            'shippingFee' => $hasPhysicalSims && $subtotal < 1000000 ? 30000 : 0,
            'pickupStores' => Warehouse::query()
                ->where('is_active', true)
                ->where('is_pickup_point', true)
                ->withCount([
                    'sims as available_sims_count' => fn ($query) => $query
                        ->where('status', SimStatus::Available)
                        ->where('is_active', true),
                ])
                ->orderBy('name')
                ->get(),
            'paymentMethods' => collect(PaymentMethod::cases())
                ->reject(fn (PaymentMethod $method): bool => $hasEsims && $method === PaymentMethod::Cod),
        ]);
    }

    public function store(
        CheckoutRequest $request,
        CartService $cart,
        CreateOrderAction $createOrder,
        PaymentManager $paymentManager,
    ): RedirectResponse {
        if ($cart->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống.');
        }

        $order = $createOrder->handle($request->validated(), $cart->ids(), $request->user());
        $cart->clear();

        if ($order->payment_method === PaymentMethod::Cod) {
            return redirect()->route('orders.success', $order);
        }

        $payment = $order->payments->firstOrFail();

        if (config('services.payment_demo_mode')) {
            return redirect()->to(URL::temporarySignedRoute(
                'payments.demo.show',
                now()->addMinutes(15),
                ['payment' => $payment->request_id],
            ));
        }

        return redirect()->away($paymentManager->gateway($order->payment_method)->createPaymentUrl($payment, $request));
    }

    public function success(Order $order): View
    {
        $order->load(['items', 'pickupWarehouse']);

        return view('checkout.success', compact('order'));
    }
}
