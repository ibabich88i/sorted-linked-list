<?php

declare(strict_types=1);

namespace Oleksandr\SortedList\Nodes;

interface NodeInterface
{
    /**
     * @return string|int
     */
    public function getValue(): string|int;

    /**
     * @return NodeInterface|null
     */
    public function getNext(): ?NodeInterface;

    /**
     * @param NodeInterface|null $node
     * @return void
     */
    public function setNext(?NodeInterface $node): void;
}
