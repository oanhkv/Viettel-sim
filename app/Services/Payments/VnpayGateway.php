<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGateway;
use App\Data\PaymentCallbackResult;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Uri;
use RuntimeException;

class VnpayGateway implements PaymentGateway
{
    public function createPaymentUrl(Payment $payment, Request $request): string
    {
        $configuration = config('services.vnpay');

        if (blank($configuration['tmn_code']) || blank($configuration['hash_secret'])) {
            throw new RuntimeException('VNPAY chưa được cấu hình.');
        }

        $payload = [
            'vnp_Version' => '2.1.0',
            'vnp_Command' => 'pay',
            'vnp_TmnCode' => $configuration['tmn_code'],
            'vnp_Amount' => $payment->amount * 100,
            'vnp_CurrCode' => 'VND',
            'vnp_TxnRef' => $payment->request_id,
            'vnp_OrderInfo' => 'Thanh toan don hang '.$payment->order->order_code,
            'vnp_OrderType' => 'other',
            'vnp_Locale' => 'vn',
            'vnp_ReturnUrl' => route('payments.vnpay.return'),
            'vnp_IpAddr' => $request->ip(),
            'vnp_CreateDate' => now()->format('YmdHis'),
            'vnp_ExpireDate' => now()->addMinutes(15)->format('YmdHis'),
        ];

        $payment->update(['request_payload' => $payload]);
        $payload['vnp_SecureHash'] = $this->signature($payload);

        return (string) Uri::of($configuration['payment_url'])->withQuery($payload);
    }

    public function verifyCallback(array $payload): PaymentCallbackResult
    {
        $providedSignature = (string) Arr::get($payload, 'vnp_SecureHash', '');
        $signaturePayload = Arr::except($payload, ['vnp_SecureHash', 'vnp_SecureHashType']);
        $signatureValid = hash_equals($this->signature($signaturePayload), $providedSignature);
        $responseCode = (string) Arr::get($payload, 'vnp_ResponseCode', '');
        $transactionStatus = (string) Arr::get($payload, 'vnp_TransactionStatus', '');

        return new PaymentCallbackResult(
            signatureValid: $signatureValid,
            successful: $signatureValid && $responseCode === '00' && $transactionStatus === '00',
            requestId: (string) Arr::get($payload, 'vnp_TxnRef', ''),
            transactionId: filled(Arr::get($payload, 'vnp_TransactionNo')) ? (string) Arr::get($payload, 'vnp_TransactionNo') : null,
            amount: (int) ((int) Arr::get($payload, 'vnp_Amount', 0) / 100),
            responseCode: $responseCode,
            payload: $payload,
        );
    }

    /** @param array<string, mixed> $payload */
    public function signature(array $payload): string
    {
        ksort($payload);
        $hashData = collect($payload)
            ->map(fn (mixed $value, string $key): string => urlencode($key).'='.urlencode((string) $value))
            ->implode('&');

        return hash_hmac('sha512', $hashData, (string) config('services.vnpay.hash_secret'));
    }
}
