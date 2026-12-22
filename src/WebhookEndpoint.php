<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class WebhookEndpoint
{
    public ?int $id;
    public ?string $url;
    public ?array $events;
    public ?string $mode;
    public ?string $status;
    public ?string $description;
    public ?string $createdAt;
    public ?string $secret;

    public function __construct(public array $raw)
    {
        $this->id = $raw['id'] ?? null;
        $this->url = $raw['url'] ?? null;
        $this->events = $raw['events'] ?? null;
        $this->mode = $raw['mode'] ?? null;
        $this->status = $raw['status'] ?? null;
        $this->description = $raw['description'] ?? null;
        $this->createdAt = $raw['created_at'] ?? null;
        $this->secret = $raw['secret'] ?? null;
    }
}
