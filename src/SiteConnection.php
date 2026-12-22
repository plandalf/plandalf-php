<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class SiteConnection
{
    public int|string|null $clientId;
    public ?string $siteUrl;
    public ?string $mode;
    public ?string $apiUrl;
    public ?string $hostUrl;
    public ?string $domain;
    public ?string $sdkUrl;
    public ?array $organization;

    public function __construct(public array $raw)
    {
        $this->clientId = $raw['client_id'] ?? null;
        $this->siteUrl = $raw['site_url'] ?? null;
        $this->mode = $raw['mode'] ?? null;
        $this->apiUrl = $raw['api_url'] ?? null;
        $this->hostUrl = $raw['host_url'] ?? null;
        $this->domain = $raw['domain'] ?? null;
        $this->sdkUrl = $raw['sdk_url'] ?? null;
        $this->organization = $raw['organization'] ?? null;
    }
}
