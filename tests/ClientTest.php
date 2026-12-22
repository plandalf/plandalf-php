<?php

declare(strict_types=1);

namespace Plandalf;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;

final class ClientTest extends TestCase
{
    public static function operations(): iterable
    {
        return [
            'getOrganization' => ['getOrganization', 'GET', '/v1/organization', [], Organization::class],
            'listOffers' => ['listOffers', 'GET', '/v1/offers', [], OfferList::class],
            'createProduct' => ['createProduct', 'POST', '/v1/products', [['field' => 'value']], Product::class],
            'listPrices' => ['listPrices', 'GET', '/v1/prices', [], PriceList::class],
            'createPrice' => ['createPrice', 'POST', '/v1/prices', [['field' => 'value']], Price::class],
            'listDiscounts' => ['listDiscounts', 'GET', '/v1/discounts', [], DiscountList::class],
            'createDiscount' => ['createDiscount', 'POST', '/v1/discounts', [['field' => 'value']], Discount::class],
            'deleteDiscount' => ['deleteDiscount', 'DELETE', '/v1/discounts/a%20b', ['a b'], DiscountDeletion::class],
            'listLinks' => ['listLinks', 'GET', '/v1/links', [], LinkList::class],
            'createLink' => ['createLink', 'POST', '/v1/links', [['field' => 'value']], Link::class],
            'refreshLinks' => ['refreshLinks', 'POST', '/v1/links/refresh', [['field' => 'value']], LinkList::class],
            'acknowledgeLink' => ['acknowledgeLink', 'POST', '/v1/links/a%20b/acknowledge', ['a b'], Link::class],
            'deleteLink' => ['deleteLink', 'DELETE', '/v1/links/a%20b', ['a b'], Deletion::class],
            'listCheckouts' => ['listCheckouts', 'GET', '/v1/checkouts', [], CheckoutPage::class],
            'createCheckout' => ['createCheckout', 'POST', '/v1/checkouts', [['field' => 'value']], CreatedCheckout::class],
            'getCheckout' => ['getCheckout', 'GET', '/v1/checkouts/a%20b', ['a b'], Checkout::class],
            'getCustomer' => ['getCustomer', 'GET', '/v1/customers/a%20b', ['a b'], Customer::class],
            'getSubscription' => ['getSubscription', 'GET', '/v1/subscriptions/a%20b', ['a b'], Subscription::class],
            'cancelSubscription' => ['cancelSubscription', 'POST', '/v1/subscriptions/a%20b/cancel', ['a b', ['field' => 'value']], Subscription::class],
            'listWebhookEndpoints' => ['listWebhookEndpoints', 'GET', '/v1/webhook_endpoints', [], WebhookEndpointList::class],
            'createWebhookEndpoint' => ['createWebhookEndpoint', 'POST', '/v1/webhook_endpoints', [['field' => 'value']], WebhookEndpoint::class],
            'deleteWebhookEndpoint' => ['deleteWebhookEndpoint', 'DELETE', '/v1/webhook_endpoints/a%20b', ['a b'], Deletion::class],
            'recordSale' => ['recordSale', 'POST', '/v1/affiliate/sales', [['field' => 'value']], AffiliateSale::class],
            'recordRefund' => ['recordRefund', 'POST', '/v1/affiliate/refunds', [['field' => 'value']], AffiliateSale::class],
            'recordCredit' => ['recordCredit', 'POST', '/v1/affiliate/credits', [['field' => 'value']], AffiliateSale::class],
            'recordDispute' => ['recordDispute', 'POST', '/v1/affiliate/disputes', [['field' => 'value']], AffiliateSale::class],
            'winDispute' => ['winDispute', 'POST', '/v1/affiliate/disputes/a%20b/won', ['a b', ['field' => 'value']], AffiliateSale::class],
            'loseDispute' => ['loseDispute', 'POST', '/v1/affiliate/disputes/a%20b/lost', ['a b', ['field' => 'value']], AffiliateSale::class],
            'closeDisputeWarning' => ['closeDisputeWarning', 'POST', '/v1/affiliate/disputes/a%20b/warning_closed', ['a b', ['field' => 'value']], AffiliateSale::class],
            'getSiteConnection' => ['getSiteConnection', 'GET', '/v1/site-connection', [], SiteConnection::class],
            'revokeSiteConnection' => ['revokeSiteConnection', 'DELETE', '/v1/site-connection', [], Revocation::class],
            'createSiteIdentity' => ['createSiteIdentity', 'POST', '/v1/site-connection/identity', [['field' => 'value']], SiteIdentity::class],
        ];
    }

    #[DataProvider('operations')]
    public function testOperation(string $method, string $verb, string $path, array $args, string $type): void
    {
        $fixture = match ($type) {
            OfferList::class => ['data' => [['slug' => 'sample']]],
            PriceList::class => ['data' => [['amount_cents' => 100]]],
            LinkList::class, DiscountList::class, WebhookEndpointList::class => ['data' => [['id' => 2]]],
            CheckoutPage::class => ['data' => [['order' => null]]],
            CreatedCheckout::class => ['session' => ['id' => 'sample'], 'token' => 'sample'],
            Subscription::class => ['current_period_end' => 123, 'items' => [], 'livemode' => false],
            SiteIdentity::class => ['token' => 'sample'],
            SiteConnection::class => ['site_url' => 'https://example.org'],
            Revocation::class => ['revoked' => true],
            DiscountDeletion::class => ['ok' => true],
            Deletion::class => ['deleted' => true, 'id' => 2],
            Organization::class, Link::class, WebhookEndpoint::class => ['id' => 2],
            default => ['id' => 'sample'],
        };
        $http = $this->createMock(ClientInterface::class);
        $http->expects(self::once())->method('sendRequest')->willReturnCallback(
            static function (RequestInterface $request) use ($verb, $path, $args, $fixture): Response {
                self::assertSame($verb, $request->getMethod());
                self::assertSame('https://admin.plandalf.dev/api' . $path, (string) $request->getUri());
                self::assertSame('Bearer fixture', $request->getHeaderLine('Authorization'));
                self::assertSame('application/json', $request->getHeaderLine('Accept'));
                if (is_array(end($args))) {
                    self::assertSame('application/json', $request->getHeaderLine('Content-Type'));
                    self::assertSame('{"field":"value"}', (string) $request->getBody());
                } else {
                    self::assertSame('', (string) $request->getBody());
                }

                return new Response($verb === 'POST' ? 201 : 200, [], json_encode($fixture, JSON_THROW_ON_ERROR));
            }
        );

        $result = (new Client('fixture', $http))->$method(...$args);
        self::assertInstanceOf($type, $result);
        self::assertSame($fixture, $result->raw);
    }

    public function testCheckoutOrdersAndCursor(): void
    {
        $http = $this->createMock(ClientInterface::class);
        $http->expects(self::once())->method('sendRequest')->willReturnCallback(
            static function (RequestInterface $request): Response {
                self::assertSame('per_page=2&cursor=a%2Bb', $request->getUri()->getQuery());

                return new Response(200, [], '{"data":[{"order":{"order_number":3,"items":[]}},{"order":null}],"meta":{"next_cursor":"next"}}');
            }
        );
        $page = (new Client('fixture', $http))->listCheckouts(['per_page' => 2, 'cursor' => 'a+b']);
        self::assertSame(3, $page->data[0]->order->orderNumber);
        self::assertNull($page->data[1]->order);
        self::assertSame('next', $page->nextCursor);
    }

    public function testResourceWrappingAndErrors(): void
    {
        $http = $this->createMock(ClientInterface::class);
        $http->expects(self::exactly(2))->method('sendRequest')->willReturn(
            new Response(200, [], '{"data":{"id":"abc"}}'),
            new Response(422, [], 'invalid input'),
        );
        $client = new Client('fixture', $http);
        self::assertSame('abc', $client->getCustomer('abc')->id);
        try {
            $client->createCheckout([]);
            self::fail('Expected an API error');
        } catch (ApiException $e) {
            self::assertSame(422, $e->status);
            self::assertSame('invalid input', $e->body);
        }
    }

    public function testWebhook(): void
    {
        $body = '{"type":"checkout.completed"}';
        $secret = random_bytes(32);
        $header = 't=1000,v1=' . hash_hmac('sha256', '1000.' . $body, $secret);
        self::assertTrue(Webhook::verify($body, $header, $secret, 1300));
        self::assertFalse(Webhook::verify($body, $header, $secret, 1301));
        self::assertFalse(Webhook::verify($body, $header, $secret, 699));
        self::assertFalse(Webhook::verify($body . ' ', $header, $secret, 1000));
        self::assertFalse(Webhook::verify($body, $header, random_bytes(32), 1000));
        self::assertFalse(Webhook::verify($body, 't=1000', $secret, 1000));
    }
}
