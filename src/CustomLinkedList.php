<?php

declare(strict_types=1);

namespace Oleksandr\SortedList;

use Oleksandr\SortedList\Nodes\NodeInterface;

interface CustomLinkedList
{
    /**
     * @param string|int $value
     * @return void
     */
    public function add(string|int $value): void;

    /**
     * @param string|int $value
     * @return void
     */
    public function remove(string|int $value): void;

    /**
     * @param string|int $value
     * @return NodeInterface|null
     */
    public function search(string|int $value): ?NodeInterface;

    /**
     * @return array
     */
    public function toArray(): array;
}
