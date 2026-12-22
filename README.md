# Plandalf PHP SDK

The PHP client for the [Plandalf API](https://plandalf.com/docs). It needs PHP 8.2 or later.

```sh
composer require plandalf/plandalf-php
```

For local development, run `composer install` and `vendor/bin/phpunit tests` in this directory.

## Connect

Keep the credential on your server. Set `PLANDALF_API_KEY` in your environment. Guzzle is the default HTTP client. You can pass a PSR-18 client as the second argument.

```php
require 'vendor/autoload.php';

$client = new Plandalf\Client(getenv('PLANDALF_API_KEY') ?: '');
```

Pass request fields and query filters as arrays with API field names. For example, use `['ids' => [1, 2]]` for a price ID filter. Responses have typed, read-only properties in camel case and a `raw` array with the original fields. Missing fields can be null. For a non-2xx response, catch `Plandalf\ApiException` and inspect `status` and `body`.

## Create a checkout link

Replace the sample identifier with your checkout's route key or UUID. Use a page on your site that loads the Plandalf browser SDK and presents that same checkout first. The browser SDK reads the session token from the URL. Only share this link with the intended buyer.

```php
$checkout = $client->createCheckout(['offer' => 'your-checkout-key']);
$token = $checkout->token ?? throw new RuntimeException('Missing checkout token');
$link = 'https://shop.example.com/checkout?session=' . rawurlencode($token);
```

## List orders attached to checkout sessions

The API export has no separate orders listing. Page through checkout sessions and skip any that have no order. This example prints each attached order number and currency.

```php
$cursor = null;
do {
    $page = $client->listCheckouts(['per_page' => 15, 'cursor' => $cursor]);
    foreach ($page->data as $checkout) {
        $order = $checkout->order;
        if ($order !== null) {
            printf("%s %s\n", $order->orderNumber, $order->currency);
        }
    }
    $cursor = $page->nextCursor;
} while ($cursor !== null && $cursor !== '');
```

## Verify a webhook

Load Composer's autoloader in your webhook handler. Set `PLANDALF_WEBHOOK_SECRET` to the endpoint secret returned at creation. Verify the original body and the `Plandalf-Signature` header before decoding JSON. The verifier rejects timestamps more than 300 seconds from the server clock in either direction.

```php
$body = file_get_contents('php://input');
$signature = $_SERVER['HTTP_PLANDALF_SIGNATURE'] ?? '';
$secret = getenv('PLANDALF_WEBHOOK_SECRET') ?: '';

if ($body === false || !Plandalf\Webhook::verify($body, $signature, $secret)) {
    http_response_code(400);
    exit;
}

$event = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
```
