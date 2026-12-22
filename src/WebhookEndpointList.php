<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class WebhookEndpointList
{
    /** @var list<WebhookEndpoint> */
    public array $data;

    public function __construct(public array $raw)
    {
        $this->data = array_map(static fn (array $item) => new WebhookEndpoint($item), $raw['data'] ?? []);
    }
}
