<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Discount
{
    public int|string|null $id;
    public ?string $uuid;
    public ?string $code;
    public ?string $name;
    public ?string $discountType;
    public int|float|string|null $percentOff;
    public int|string|null $amountOffCents;
    public ?string $frequency;
    public int|string|null $frequencyDuration;
    public ?string $status;
    public ?string $currency;
    public ?string $expiresAt;
    public int|string|null $usageLimit;
    public int|string|null $timesRedeemed;
    public ?bool $reusable;
    public ?string $source;
    /** @var list<int> */
    public array $limitedPriceIds;
    /** @var list<Link> */
    public array $links;
    public ?string $createdAt;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->uuid = $raw['uuid'] ?? null;
        $this->code = $raw['code'] ?? null;
        $this->name = $raw['name'] ?? null;
        $this->discountType = $raw['discount_type'] ?? null;
        $this->percentOff = $raw['percent_off'] ?? null;
        $this->amountOffCents = $raw['amount_off_cents'] ?? null;
        $this->frequency = $raw['frequency'] ?? null;
        $this->frequencyDuration = $raw['frequency_duration'] ?? null;
        $this->status = $raw['status'] ?? null;
        $this->currency = $raw['currency'] ?? null;
        $this->expiresAt = $raw['expires_at'] ?? null;
        $this->usageLimit = $raw['usage_limit'] ?? null;
        $this->timesRedeemed = $raw['times_redeemed'] ?? null;
        $this->reusable = $raw['reusable'] ?? null;
        $this->source = $raw['source'] ?? null;
        $this->limitedPriceIds = $raw['limited_price_ids'] ?? [];
        $this->links = array_map(static fn (array $item) => new Link($item), $raw['links'] ?? []);
        $this->createdAt = $raw['created_at'] ?? null;
    }
}
