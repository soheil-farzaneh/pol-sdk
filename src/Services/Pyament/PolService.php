<?php

namespace Aqayepardakht\PolSdk\Services\Payment;

use Aqayepardakht\PolSdk\Interfaces\PolPaymentStrategy;
use Aqayepardakht\PolSdk\Services\Payment\PolPaymentStrategyFactory;
use Aqayepardakht\PolSdk\Invoice;

class PaymentService {
    private string $pin;
    public Invoice $invoice;

    public function __construct(string $pin, Invoice $invoice) {
        $this->pin = $pin;
        $this->invoice = $invoice;
    }

    public function authorize(): self {
        $trackingCode = $this->process(
            PaymentStrategyFactory::make('authorize', $this->pin, $this->invoice)
        );

        $this->invoice->setTrackingCode($trackingCode);

        return $this;
    }

    public function getOtp(): self {
        $trackingCode = $this->process(
            PaymentStrategyFactory::make('otp', $this->pin, $this->invoice)
        );

        $this->invoice->setTrackingCode($trackingCode);

        return $this;
    }

    public function verify(?string $trackingCode = null): self {
        $trackingCode = $trackingCode ?? $this->invoice->getTrackingCode();

        $this->process(PaymentStrategyFactory::make('verify', $trackingCode));

        return $this;
    }

    protected function process(PaymentStrategy $strategy) {
        try {
            return $strategy->process();
        } catch (\Exception $e) {
            throw new \RuntimeException("Failed to process payment: " . $e->getMessage());
        }
    }

    public function getInvoice(): Invoice {
        return $this->invoice;
    }
}