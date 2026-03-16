<?php

declare(strict_types=1);

namespace Oleksandr\SortedList\Nodes;

interface NodeFactoryInterface
{
    /**
     * @param string|int $value
     * @return NodeInterface
     */
    public function create(string|int $value): NodeInterface;
}
