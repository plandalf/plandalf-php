<?php

declare(strict_types=1);

namespace Plandalf;

final readonly class LinkList
{
    /** @var list<Link> */
    public array $data;

    public function __construct(public array $raw)
    {
        $this->data = array_map(static fn (array $item) => new Link($item), $raw['data'] ?? []);
    }
}
