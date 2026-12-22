<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Organization
{
    public ?int $id;
    public ?string $name;
    public ?string $ulid;
    public ?string $defaultCurrency;
    public ?array $apiKey;
    public ?string $sdkUrl;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->name = $raw['name'] ?? null;
        $this->ulid = $raw['ulid'] ?? null;
        $this->defaultCurrency = $raw['default_currency'] ?? null;
        $this->apiKey = $raw['api_key'] ?? null;
        $this->sdkUrl = $raw['sdk_url'] ?? null;
    }
}
