<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Product
{
    public int|string|null $id;
    public ?string $uuid;
    public ?string $lookupKey;
    public ?string $name;
    public ?string $description;
    public ?string $status;
    public ?string $source;
    public ?string $createdAt;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->uuid = $raw['uuid'] ?? null;
        $this->lookupKey = $raw['lookup_key'] ?? null;
        $this->name = $raw['name'] ?? null;
        $this->description = $raw['description'] ?? null;
        $this->status = $raw['status'] ?? null;
        $this->source = $raw['source'] ?? null;
        $this->createdAt = $raw['created_at'] ?? null;
    }
}
