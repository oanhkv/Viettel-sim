<?php

namespace App\Http\Controllers;

use App\Actions\CreateOrderAction;
use App\Enums\PaymentMethod;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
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

        return view('checkout.create', [
            'items' => $cart->items(),
            'subtotal' => $cart->subtotal(),
            'user' => $user,
            'address' => $user?->addresses()->orderByDesc('is_default')->first(),
            'paymentMethods' => PaymentMethod::cases(),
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
        $order->load('items');

        return view('checkout.success', compact('order'));
    }
}
