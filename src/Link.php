<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Link
{
    public ?int $id;
    public ?string $system;
    public ?string $site;
    public ?string $externalType;
    public ?string $externalId;
    public ?string $externalName;
    public ?string $externalUrl;
    public ?string $role;
    public ?array $price;
    public ?array $snapshot;
    public ?array $drift;
    public ?bool $driftAcknowledged;
    public ?string $updatedAt;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->system = $raw['system'] ?? null;
        $this->site = $raw['site'] ?? null;
        $this->externalType = $raw['external_type'] ?? null;
        $this->externalId = $raw['external_id'] ?? null;
        $this->externalName = $raw['external_name'] ?? null;
        $this->externalUrl = $raw['external_url'] ?? null;
        $this->role = $raw['role'] ?? null;
        $this->price = $raw['price'] ?? null;
        $this->snapshot = $raw['snapshot'] ?? null;
        $this->drift = $raw['drift'] ?? null;
        $this->driftAcknowledged = $raw['drift_acknowledged'] ?? null;
        $this->updatedAt = $raw['updated_at'] ?? null;
    }
}
