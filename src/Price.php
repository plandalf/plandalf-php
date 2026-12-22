<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Price
{
    public int|string|null $id;
    public ?string $lookupKey;
    public ?string $name;
    public ?array $product;
    public ?int $amountCents;
    public ?string $currency;
    public ?array $recurring;
    public int|string|null $trialPeriodDays;
    public ?bool $active;
    public int|string|null $productId;
    public array|string|null $metadata;
    public array|string|null $bindings;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->lookupKey = $raw['lookup_key'] ?? null;
        $this->name = $raw['name'] ?? null;
        $this->product = $raw['product'] ?? null;
        $this->amountCents = $raw['amount_cents'] ?? null;
        $this->currency = $raw['currency'] ?? null;
        $this->recurring = $raw['recurring'] ?? null;
        $this->trialPeriodDays = $raw['trial_period_days'] ?? null;
        $this->active = $raw['active'] ?? null;
        $this->productId = $raw['product_id'] ?? null;
        $this->metadata = $raw['metadata'] ?? null;
        $this->bindings = $raw['bindings'] ?? null;
    }
}
