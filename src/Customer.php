<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Customer
{
    public int|string|null $id;
    public ?string $referenceId;
    public ?string $name;
    public ?string $email;
    public ?string $currency;
    public ?string $timezone;
    public ?bool $hasDefaultPaymentMethod;
    public ?bool $isNewCustomer;
    public ?string $createdAt;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->referenceId = $raw['reference_id'] ?? null;
        $this->name = $raw['name'] ?? null;
        $this->email = $raw['email'] ?? null;
        $this->currency = $raw['currency'] ?? null;
        $this->timezone = $raw['timezone'] ?? null;
        $this->hasDefaultPaymentMethod = $raw['has_default_payment_method'] ?? null;
        $this->isNewCustomer = $raw['is_new_customer'] ?? null;
        $this->createdAt = $raw['created_at'] ?? null;
    }
}
