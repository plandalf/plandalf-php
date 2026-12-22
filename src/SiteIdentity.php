<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class SiteIdentity
{
    public ?string $token;

    public function __construct(public array $raw)
    {
        $this->token = $raw['token'] ?? null;
    }
}
