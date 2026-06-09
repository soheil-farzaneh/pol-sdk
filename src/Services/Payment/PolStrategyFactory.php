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
                [$pin, $invoice] = $params;
                return new PolOtpStrategy($pin, $invoice);
            case 'verify':
                [$code, $pin, $invoice] = $params;
                return new PolVerifyStrategy($code, $pin, $invoice);
            default:
                throw new \InvalidArgumentException("Invalid payment strategy type: $type");
        }
    }
}