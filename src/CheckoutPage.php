<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class CheckoutPage
{
    /** @var list<Checkout> */
    public array $data;
    public ?string $path;
    public ?int $perPage;
    public ?string $nextCursor;
    public ?string $nextPageUrl;
    public ?string $prevCursor;
    public ?string $prevPageUrl;

    public function __construct(public array $raw)
    {
        $this->data = array_map(static fn (array $item) => new Checkout($item), $raw['data'] ?? []);
        $this->path = $raw['path'] ?? $raw['meta']['path'] ?? null;
        $this->perPage = $raw['per_page'] ?? $raw['meta']['per_page'] ?? null;
        $this->nextCursor = $raw['next_cursor'] ?? $raw['meta']['next_cursor'] ?? null;
        $this->nextPageUrl = $raw['next_page_url'] ?? $raw['meta']['next_page_url'] ?? null;
        $this->prevCursor = $raw['prev_cursor'] ?? $raw['meta']['prev_cursor'] ?? null;
        $this->prevPageUrl = $raw['prev_page_url'] ?? $raw['meta']['prev_page_url'] ?? null;
    }
}
