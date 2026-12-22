<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class AffiliateSale
{
    public ?string $id;
    public ?array $attribution;
    public ?array $commission;
    public ?int $refundedCents;
    public ?string $status;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->attribution = $raw['attribution'] ?? null;
        $this->commission = $raw['commission'] ?? null;
        $this->refundedCents = $raw['refunded_cents'] ?? null;
        $this->status = $raw['status'] ?? null;
    }
}
