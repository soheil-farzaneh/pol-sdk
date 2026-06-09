# POL PHP SDK

Official PHP SDK for integrating with the POL Payment Gateway.

## Requirements

* PHP 8.1 or higher
* Composer

---

## Installation

Install the package via Composer:

```bash
composer require aqayepardakht/pol-sdk
```

---

## Authorize Payment

```php
use Aqayepardakht\PolSdk\Services\Payment\PolService;

$service = new PolService($pin, $invoice);

$response = $service->authorize();
```

---

## Request OTP

```php

$response = $service->getOtp();

var_dump($response);
```

---


## Verify Transaction

```php
$response = $service->verify();
```

---

## Invoice Parameters

| Parameter     | Type    | Required | Description               |
| ------------- | ------- | -------- | ------------------------- |
| amount        | integer | Yes      | Transaction amount        |
| mobile        | string  | No       | Customer mobile number    |
| email         | string  | No       | Customer email address    |
| tracking_code | string  | No       | Transaction tracking code |

Example:

```php
$invoice = new Invoice([
    'amount' => 100000,
    'phone'  => '09123456789',
    'email'  => 'user@example.com'
]);
```



