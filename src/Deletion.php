<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Deletion
{
    public ?int $id;
    public ?bool $deleted;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->deleted = $raw['deleted'] ?? null;
    }
}
