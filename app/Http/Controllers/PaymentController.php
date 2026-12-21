<?php

namespace App\Http\Controllers;

use App\Actions\CompletePaymentAction;
use App\Data\PaymentCallbackResult;
use App\Models\Payment;
use App\Services\Payments\MomoGateway;
use App\Services\Payments\VnpayGateway;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function demo(Payment $payment): View
    {
        abort_unless(config('services.payment_demo_mode'), 404);
        $payment->load('order.items');

        return view('payments.demo', compact('payment'));
    }

    public function demoComplete(Request $request, Payment $payment, CompletePaymentAction $completePayment): RedirectResponse
    {
        abort_unless(config('services.payment_demo_mode'), 404);
        $request->validate(['result' => ['required', 'in:success,cancel']]);

        $result = new PaymentCallbackResult(
            signatureValid: true,
            successful: $request->string('result')->toString() === 'success',
            requestId: $payment->request_id,
            transactionId: 'DEMO-'.now()->format('YmdHis'),
            amount: $payment->amount,
            responseCode: $request->string('result')->toString() === 'success' ? '00' : '24',
            payload: ['mode' => 'demo', 'result' => $request->string('result')->toString()],
        );

        $processedPayment = $completePayment->handle($result);

        return redirect()->route('orders.success', $processedPayment->order)
            ->with($result->successful ? 'success' : 'error', $result->successful ? 'Thanh toán mô phỏng thành công.' : 'Bạn đã hủy thanh toán mô phỏng.');
    }

    public function vnpayReturn(Request $request, VnpayGateway $gateway, CompletePaymentAction $completePayment): RedirectResponse
    {
        $result = $gateway->verifyCallback($request->query());

        if (! $result->signatureValid) {
            return redirect()->route('home')->with('error', 'Không thể xác minh chữ ký phản hồi từ VNPAY.');
        }

        $payment = $completePayment->handle($result);

        return redirect()->route('orders.success', $payment->order)
            ->with($result->successful ? 'success' : 'error', $result->successful ? 'Thanh toán VNPAY thành công.' : 'Thanh toán VNPAY không thành công.');
    }

    public function vnpayIpn(Request $request, VnpayGateway $gateway, CompletePaymentAction $completePayment): JsonResponse
    {
        $result = $gateway->verifyCallback($request->query());

        if (! $result->signatureValid) {
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid Signature']);
        }

        $completePayment->handle($result);

        return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success']);
    }

    public function momoReturn(Request $request, MomoGateway $gateway, CompletePaymentAction $completePayment): RedirectResponse
    {
        $result = $gateway->verifyCallback($request->all());

        if (! $result->signatureValid) {
            return redirect()->route('home')->with('error', 'Không thể xác minh chữ ký phản hồi từ MoMo.');
        }

        $payment = $completePayment->handle($result);

        return redirect()->route('orders.success', $payment->order)
            ->with($result->successful ? 'success' : 'error', $result->successful ? 'Thanh toán MoMo thành công.' : 'Thanh toán MoMo không thành công.');
    }

    public function momoIpn(Request $request, MomoGateway $gateway, CompletePaymentAction $completePayment): JsonResponse
    {
        $result = $gateway->verifyCallback($request->all());

        if (! $result->signatureValid) {
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        $completePayment->handle($result);

        return response()->json(['message' => 'success']);
    }
}
