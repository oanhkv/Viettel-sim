<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGateway;
use App\Data\PaymentCallbackResult;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MomoGateway implements PaymentGateway
{
    public function createPaymentUrl(Payment $payment, Request $request): string
    {
        $configuration = config('services.momo');

        if (blank($configuration['partner_code']) || blank($configuration['access_key']) || blank($configuration['secret_key'])) {
            throw new RuntimeException('MoMo chưa được cấu hình.');
        }

        $payload = [
            'partnerCode' => $configuration['partner_code'],
            'partnerName' => config('app.name'),
            'storeId' => $configuration['partner_code'],
            'requestId' => $payment->request_id,
            'amount' => (string) $payment->amount,
            'orderId' => $payment->request_id,
            'orderInfo' => 'Thanh toán đơn hàng '.$payment->order->order_code,
            'redirectUrl' => route('payments.momo.return'),
            'ipnUrl' => route('payments.momo.ipn'),
            'lang' => 'vi',
            'requestType' => 'captureWallet',
            'autoCapture' => true,
            'extraData' => '',
        ];
        $payload['signature'] = $this->createSignature($payload);

        $payment->update(['request_payload' => $payload]);

        $response = Http::connectTimeout(5)
            ->timeout(15)
            ->asJson()
            ->post($configuration['endpoint'], $payload)
            ->throw();

        $payUrl = $response->json('payUrl');

        if (! is_string($payUrl) || $payUrl === '') {
            throw new RuntimeException('MoMo không trả về đường dẫn thanh toán hợp lệ.');
        }

        return $payUrl;
    }

    public function verifyCallback(array $payload): PaymentCallbackResult
    {
        $providedSignature = (string) Arr::get($payload, 'signature', '');
        $signatureValid = hash_equals($this->callbackSignature($payload), $providedSignature);
        $resultCode = (string) Arr::get($payload, 'resultCode', '');

        return new PaymentCallbackResult(
            signatureValid: $signatureValid,
            successful: $signatureValid && $resultCode === '0',
            requestId: (string) Arr::get($payload, 'orderId', ''),
            transactionId: filled(Arr::get($payload, 'transId')) ? (string) Arr::get($payload, 'transId') : null,
            amount: (int) Arr::get($payload, 'amount', 0),
            responseCode: $resultCode,
            payload: $payload,
        );
    }

    /** @param array<string, mixed> $payload */
    public function createSignature(array $payload): string
    {
        $rawSignature = 'accessKey='.config('services.momo.access_key')
            .'&amount='.$payload['amount']
            .'&extraData='.$payload['extraData']
            .'&ipnUrl='.$payload['ipnUrl']
            .'&orderId='.$payload['orderId']
            .'&orderInfo='.$payload['orderInfo']
            .'&partnerCode='.$payload['partnerCode']
            .'&redirectUrl='.$payload['redirectUrl']
            .'&requestId='.$payload['requestId']
            .'&requestType='.$payload['requestType'];

        return hash_hmac('sha256', $rawSignature, (string) config('services.momo.secret_key'));
    }

    /** @param array<string, mixed> $payload */
    public function callbackSignature(array $payload): string
    {
        $rawSignature = 'accessKey='.config('services.momo.access_key')
            .'&amount='.Arr::get($payload, 'amount', '')
            .'&extraData='.Arr::get($payload, 'extraData', '')
            .'&message='.Arr::get($payload, 'message', '')
            .'&orderId='.Arr::get($payload, 'orderId', '')
            .'&orderInfo='.Arr::get($payload, 'orderInfo', '')
            .'&orderType='.Arr::get($payload, 'orderType', '')
            .'&partnerCode='.Arr::get($payload, 'partnerCode', '')
            .'&payType='.Arr::get($payload, 'payType', '')
            .'&requestId='.Arr::get($payload, 'requestId', '')
            .'&responseTime='.Arr::get($payload, 'responseTime', '')
            .'&resultCode='.Arr::get($payload, 'resultCode', '')
            .'&transId='.Arr::get($payload, 'transId', '');

        return hash_hmac('sha256', $rawSignature, (string) config('services.momo.secret_key'));
    }
}
