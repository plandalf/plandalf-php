<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Offer
{
    public ?string $id;
    public ?string $slug;
    public ?string $name;
    public ?string $status;
    public ?bool $testMode;
    public ?string $checkoutUrl;
    public ?array $priceLookupKeys;
    public ?array $priceIds;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->slug = $raw['slug'] ?? null;
        $this->name = $raw['name'] ?? null;
        $this->status = $raw['status'] ?? null;
        $this->testMode = $raw['test_mode'] ?? null;
        $this->checkoutUrl = $raw['checkout_url'] ?? null;
        $this->priceLookupKeys = $raw['price_lookup_keys'] ?? null;
        $this->priceIds = $raw['price_ids'] ?? null;
    }
}
