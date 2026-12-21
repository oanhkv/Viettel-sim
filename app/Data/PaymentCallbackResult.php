<?php

namespace App\Data;

final readonly class PaymentCallbackResult
{
    /** @param array<string, mixed> $payload */
    public function __construct(
        public bool $signatureValid,
        public bool $successful,
        public string $requestId,
        public ?string $transactionId,
        public int $amount,
        public ?string $responseCode,
        public array $payload,
    ) {}
}
