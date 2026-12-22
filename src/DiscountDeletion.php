<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class DiscountDeletion
{
    public ?bool $ok;

    public function __construct(public array $raw)
    {
        $this->ok = $raw['ok'] ?? null;
    }
}
