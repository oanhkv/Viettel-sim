<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\CreateOrderAction;
use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CreateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\URL;

class OrderController extends Controller
{
    public function store(CreateOrderRequest $request, CreateOrderAction $createOrder, PaymentManager $paymentManager): JsonResponse
    {
        $validated = $request->validated();
        $order = $createOrder->handle($validated, $validated['sim_ids'], $request->user());
        $paymentUrl = null;

        if ($order->payment_method !== PaymentMethod::Cod) {
            $payment = $order->payments->firstOrFail();
            $paymentUrl = config('services.payment_demo_mode')
                ? URL::temporarySignedRoute('payments.demo.show', now()->addMinutes(15), ['payment' => $payment->request_id])
                : $paymentManager->gateway($order->payment_method)->createPaymentUrl($payment, $request);
        }

        return (new OrderResource($order->load('items')))
            ->additional(['payment_url' => $paymentUrl])
            ->response()
            ->setStatusCode(201);
    }
}
