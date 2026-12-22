<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class Revocation
{
    public ?bool $revoked;

    public function __construct(public array $raw)
    {
        $this->revoked = $raw['revoked'] ?? null;
    }
}
