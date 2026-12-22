<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Order
{
    public int|string|null $id;
    public int|string|null $orderNumber;
    public ?array $status;
    public ?int $totalAmount;
    public ?string $currency;
    public ?string $completedAt;
    public ?array $customer;
    public array|string|null $items;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->orderNumber = $raw['order_number'] ?? null;
        $this->status = $raw['status'] ?? null;
        $this->totalAmount = $raw['total_amount'] ?? null;
        $this->currency = $raw['currency'] ?? null;
        $this->completedAt = $raw['completed_at'] ?? null;
        $this->customer = $raw['customer'] ?? null;
        $this->items = $raw['items'] ?? null;
    }
}
