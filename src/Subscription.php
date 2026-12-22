<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Subscription
{
    public ?string $object;
    public ?string $id;
    public ?string $status;
    public int|string|null $currentPeriodEnd;
    public ?bool $cancelAtPeriodEnd;
    public int|string|null $cancelAt;
    public int|string|null $canceledAt;
    public int|string|null $endedAt;
    public bool|string|null $livemode;
    public int|string|null $invoice;
    public ?array $customer;
    public array|string|null $items;
    public array|string|null $recovery;

    public function __construct(public array $raw)
    {
        $this->object = $raw['object'] ?? null;
        $this->id = $raw['id'] ?? null;
        $this->status = $raw['status'] ?? null;
        $this->currentPeriodEnd = $raw['current_period_end'] ?? null;
        $this->cancelAtPeriodEnd = $raw['cancel_at_period_end'] ?? null;
        $this->cancelAt = $raw['cancel_at'] ?? null;
        $this->canceledAt = $raw['canceled_at'] ?? null;
        $this->endedAt = $raw['ended_at'] ?? null;
        $this->livemode = $raw['livemode'] ?? null;
        $this->invoice = $raw['invoice'] ?? null;
        $this->customer = $raw['customer'] ?? null;
        $this->items = $raw['items'] ?? null;
        $this->recovery = $raw['recovery'] ?? null;
    }
}
