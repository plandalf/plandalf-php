<?php

declare(strict_types=1);

namespace Plandalf;

use GuzzleHttp\Client as Guzzle;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Client\ClientInterface;

final readonly class Client
{
    private const BASE = 'https://admin.plandalf.dev/api';

    public function __construct(
        #[\SensitiveParameter] private string $token,
        private ClientInterface $http = new Guzzle(['timeout' => 30]),
    ) {
        if (trim($token) === '') {
            throw new \InvalidArgumentException('A Plandalf credential is required.');
        }
    }

    public function getOrganization(): Organization
    {
        return new Organization($this->request('GET', '/v1/organization'));
    }

    public function listOffers(array $query = []): OfferList
    {
        return new OfferList($this->request('GET', '/v1/offers', query: $query));
    }

    public function createProduct(array $body): Product
    {
        return new Product($this->request('POST', '/v1/products', body: $body));
    }

    public function listPrices(array $query = []): PriceList
    {
        return new PriceList($this->request('GET', '/v1/prices', query: $query));
    }

    public function createPrice(array $body): Price
    {
        return new Price($this->request('POST', '/v1/prices', body: $body));
    }

    public function listDiscounts(array $query = []): DiscountList
    {
        return new DiscountList($this->request('GET', '/v1/discounts', query: $query));
    }

    public function createDiscount(array $body): Discount
    {
        return new Discount($this->request('POST', '/v1/discounts', body: $body));
    }

    public function deleteDiscount(string|int $code): DiscountDeletion
    {
        return new DiscountDeletion($this->request('DELETE', '/v1/discounts/' . self::segment($code)));
    }

    public function listLinks(array $query = []): LinkList
    {
        return new LinkList($this->request('GET', '/v1/links', query: $query));
    }

    public function createLink(array $body): Link
    {
        return new Link($this->request('POST', '/v1/links', body: $body));
    }

    public function refreshLinks(array $body): LinkList
    {
        return new LinkList($this->request('POST', '/v1/links/refresh', body: $body));
    }

    public function acknowledgeLink(string|int $link): Link
    {
        return new Link($this->request('POST', '/v1/links/' . self::segment($link) . '/acknowledge'));
    }

    public function deleteLink(string|int $link): Deletion
    {
        return new Deletion($this->request('DELETE', '/v1/links/' . self::segment($link)));
    }

    public function listCheckouts(array $query = []): CheckoutPage
    {
        return new CheckoutPage($this->request('GET', '/v1/checkouts', query: $query));
    }

    public function createCheckout(array $body): CreatedCheckout
    {
        return new CreatedCheckout($this->request('POST', '/v1/checkouts', body: $body));
    }

    public function getCheckout(string|int $checkout): Checkout
    {
        $result = $this->request('GET', '/v1/checkouts/' . self::segment($checkout));

        return new Checkout($result['data'] ?? $result);
    }

    public function getCustomer(string|int $customer): Customer
    {
        $result = $this->request('GET', '/v1/customers/' . self::segment($customer));

        return new Customer($result['data'] ?? $result);
    }

    public function getSubscription(string|int $subscription, array $query = []): Subscription
    {
        return new Subscription($this->request('GET', '/v1/subscriptions/' . self::segment($subscription), query: $query));
    }

    public function cancelSubscription(string|int $subscription, array $body = []): Subscription
    {
        return new Subscription($this->request('POST', '/v1/subscriptions/' . self::segment($subscription) . '/cancel', body: $body));
    }

    public function listWebhookEndpoints(): WebhookEndpointList
    {
        return new WebhookEndpointList($this->request('GET', '/v1/webhook_endpoints'));
    }

    public function createWebhookEndpoint(array $body): WebhookEndpoint
    {
        return new WebhookEndpoint($this->request('POST', '/v1/webhook_endpoints', body: $body));
    }

    public function deleteWebhookEndpoint(string|int $webhookEndpoint): Deletion
    {
        return new Deletion($this->request('DELETE', '/v1/webhook_endpoints/' . self::segment($webhookEndpoint)));
    }

    public function recordSale(array $body): AffiliateSale
    {
        return new AffiliateSale($this->request('POST', '/v1/affiliate/sales', body: $body));
    }

    public function recordRefund(array $body): AffiliateSale
    {
        return new AffiliateSale($this->request('POST', '/v1/affiliate/refunds', body: $body));
    }

    public function recordCredit(array $body): AffiliateSale
    {
        return new AffiliateSale($this->request('POST', '/v1/affiliate/credits', body: $body));
    }

    public function recordDispute(array $body): AffiliateSale
    {
        return new AffiliateSale($this->request('POST', '/v1/affiliate/disputes', body: $body));
    }

    public function winDispute(string|int $externalId, array $body): AffiliateSale
    {
        return new AffiliateSale($this->request('POST', '/v1/affiliate/disputes/' . self::segment($externalId) . '/won', body: $body));
    }

    public function loseDispute(string|int $externalId, array $body): AffiliateSale
    {
        return new AffiliateSale($this->request('POST', '/v1/affiliate/disputes/' . self::segment($externalId) . '/lost', body: $body));
    }

    public function closeDisputeWarning(string|int $externalId, array $body): AffiliateSale
    {
        return new AffiliateSale($this->request('POST', '/v1/affiliate/disputes/' . self::segment($externalId) . '/warning_closed', body: $body));
    }

    public function getSiteConnection(): SiteConnection
    {
        return new SiteConnection($this->request('GET', '/v1/site-connection'));
    }

    public function revokeSiteConnection(): Revocation
    {
        return new Revocation($this->request('DELETE', '/v1/site-connection'));
    }

    public function createSiteIdentity(array $body): SiteIdentity
    {
        return new SiteIdentity($this->request('POST', '/v1/site-connection/identity', body: $body));
    }

    private static function segment(string|int $value): string
    {
        if (in_array($value, ['', '.', '..'], true)) {
            throw new \InvalidArgumentException('Invalid resource identifier.');
        }

        return rawurlencode((string) $value);
    }

    private function request(string $method, string $path, array $query = [], ?array $body = null): array
    {
        $url = self::BASE . $path;
        $params = http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        if ($params !== '') {
            $url .= '?' . $params;
        }

        $headers = ['Authorization' => 'Bearer ' . $this->token, 'Accept' => 'application/json'];
        if ($body !== null) {
            $headers['Content-Type'] = 'application/json';
        }

        $response = $this->http->sendRequest(new Request(
            $method,
            $url,
            $headers,
            $body === null ? null : json_encode((object) $body, JSON_THROW_ON_ERROR),
        ));

        $status = $response->getStatusCode();
        $content = (string) $response->getBody();
        if ($status < 200 || $status >= 300) {
            throw new ApiException($status, $content);
        }

        $result = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($result) || !str_starts_with(ltrim($content), '{')) {
            throw new \UnexpectedValueException('Expected a JSON object from Plandalf.');
        }

        return $result;
    }
}
