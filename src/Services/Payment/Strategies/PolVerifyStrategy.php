<?php 

namespace Aqayepardakht\PolSdk\Services\Payment\Strategies;

use Aqayepardakht\PolSdk\Interfaces\PolPaymentStrategy;
use Aqayepardakht\Http\Client;
use Aqayepardakht\PolSdk\Helper;
use Aqayepardakht\PolSdk\Invoice;

class PolVerifyStrategy implements PolPaymentStrategy {

    protected $pin;
    protected $code;
    protected $invoice;

    public function __construct(string $code, string $pin, Invoice $invoice) {
        $this->pin     = $pin;
        $this->code    = $code;
        $this->invoice = $invoice;
    }

    public function process() {
        Helper::validateUrl($this->invoice->callback);
 
        $params        = $this->invoice->getItems();
        $params["pin"] = $this->pin;
        $params["code"] = $this->code;

        $response = (new Client())->post(Helper::getBaseUrl('verify'), $params);

        $response = $response->json();

        if (!$response) {
            throw new \Exception("Error: مشکلی در اتصال به آقای پرداخت وجود دارد لطفا دوباره تلاش کنید", 0);
        }

        if ($response->status == 'error') {
            throw new \Exception("Error: ".$response->message, $response->code);
        }

        return $response;
   
    }
}