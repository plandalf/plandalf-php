<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class CreatedCheckout
{
    public array|string|null $session;
    public ?string $token;

    public function __construct(public array $raw)
    {
        $this->session = $raw['session'] ?? null;
        $this->token = $raw['token'] ?? null;
    }
}
