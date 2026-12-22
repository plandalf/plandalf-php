<?php

declare(strict_types=1);

namespace Plandalf;

final class Webhook
{
    public static function verify(
        string $body,
        string $signature,
        #[\SensitiveParameter] string $secret,
        ?int $now = null,
    ): bool {
        if ($secret === '' || !preg_match('/^t=([0-9]+),\s*v1=([a-f0-9]{64})$/D', $signature, $matches)) {
            return false;
        }

        if (abs(($now ?? time()) - (int) $matches[1]) > 300) {
            return false;
        }

        $expected = hash_hmac('sha256', $matches[1] . '.' . $body, $secret);

        return hash_equals($expected, $matches[2]);
    }
}
