<?php

declare(strict_types=1);

namespace Oleksandr\SortedList\Nodes;

class Node implements NodeInterface
{
    private ?NodeInterface $next = null;

    public function __construct(
        private readonly string|int $value
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getValue(): string|int
    {
        return $this->value;
    }

    /**
     * @inheritDoc
     */
    public function getNext(): ?NodeInterface
    {
        return $this->next;
    }

    /**
     * @inheritDoc
     */
    public function setNext(?NodeInterface $node): void
    {
        $this->next = $node;
    }
}
