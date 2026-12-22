<?php

declare(strict_types=1);

namespace Plandalf;

final class ApiException extends \RuntimeException
{
    public function __construct(public readonly int $status, public readonly string $body)
    {
        parent::__construct("Plandalf returned HTTP $status.", $status);
    }
}
