<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Checkout
{
    public int|string|null $id;
    public ?string $status;
    public ?Customer $customer;
    public ?string $expiresAt;
    public ?string $finalizedAt;
    public ?array $metadata;
    public ?array $discounts;
    public ?array $properties;
    public ?array $lineItems;
    public ?int $total;
    public ?int $taxes;
    public ?int $inclusiveTaxes;
    public ?int $subtotal;
    public ?string $currency;
    public ?string $cartTemplateUrl;
    public ?string $paymentConfirmedAt;
    public ?bool $paymentMethodLocked;
    public ?array $paymentMethod;
    public ?Order $order;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->status = $raw['status'] ?? null;
        $this->customer = isset($raw['customer']) ? new Customer($raw['customer']) : null;
        $this->expiresAt = $raw['expires_at'] ?? null;
        $this->finalizedAt = $raw['finalized_at'] ?? null;
        $this->metadata = $raw['metadata'] ?? null;
        $this->discounts = $raw['discounts'] ?? null;
        $this->properties = $raw['properties'] ?? null;
        $this->lineItems = $raw['line_items'] ?? null;
        $this->total = $raw['total'] ?? null;
        $this->taxes = $raw['taxes'] ?? null;
        $this->inclusiveTaxes = $raw['inclusive_taxes'] ?? null;
        $this->subtotal = $raw['subtotal'] ?? null;
        $this->currency = $raw['currency'] ?? null;
        $this->cartTemplateUrl = $raw['cart_template_url'] ?? null;
        $this->paymentConfirmedAt = $raw['payment_confirmed_at'] ?? null;
        $this->paymentMethodLocked = $raw['payment_method_locked'] ?? null;
        $this->paymentMethod = $raw['payment_method'] ?? null;
        $this->order = isset($raw['order']) ? new Order($raw['order']) : null;
    }
}
