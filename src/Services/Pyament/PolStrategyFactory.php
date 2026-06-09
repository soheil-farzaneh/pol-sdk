<?php

namespace Aqayepardakht\PolSdk\Services\Payment;

use Aqayepardakht\PolSdk\Services\Payment\Strategies\{
    PolAuthorizeStrategy,
    PolOtpStrategy,
    PolVerifyStrategy
};
use Aqayepardakht\PolSdk\Interfaces\PolPaymentStrategy;
use Aqayepardakht\PolSdk\Invoice;

class PolStrategyFactory
{
    public static function make(string $type, ...$params): PolPaymentStrategy
    {
        switch ($type) {
            case 'authorize':
                [$pin, $invoice] = $params;
                return new PolAuthorizeStrategy($pin, $invoice);
            case 'otp':
                [$pin, $traceCode, $amount] = $params;
                return new PolOtpStrategy($pin, $traceCode, $amount);
            case 'verify':
                [$trackingCode] = $params;
                return new PolVerifyStrategy($trackingCode);
            default:
                throw new \InvalidArgumentException("Invalid payment strategy type: $type");
        }
    }
}