<?php

declare(strict_types=1);

namespace Oleksandr\SortedList\Nodes;
class NodeFactory implements NodeFactoryInterface
{
    /**
     * @inheritDoc
     */
    public function create(int|string $value): NodeInterface
    {
        return new Node($value);
    }
}
