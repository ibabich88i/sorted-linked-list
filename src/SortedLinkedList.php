<?php

declare(strict_types=1);

namespace Oleksandr\SortedList;

use Countable;
use Generator;
use IteratorAggregate;
use Oleksandr\SortedList\Nodes\NodeFactory;
use Oleksandr\SortedList\Nodes\NodeFactoryInterface;
use Oleksandr\SortedList\Nodes\NodeInterface;
use RuntimeException;
use Traversable;

/**
 * @template T of int|string
 * @implements IteratorAggregate<int, NodeInterface<T>>
 */
class SortedLinkedList implements CustomLinkedList, IteratorAggregate, Countable
{
    private const array ALLOWED_TYPES = ['integer', 'string'];
    private NodeFactoryInterface $nodeFactory;

    /** @var NodeInterface<T>|null */
    private ?NodeInterface $head = null;

    private string $listType;
    private int $count = 0;

    /**
     * @param string $listType Type of values ('integer' or 'string')
     */
    public function __construct(string $listType)
    {
        $listType = strtolower(trim($listType));
        Validator::validateAllowedTypes($listType, SortedLinkedList::ALLOWED_TYPES);

        $this->listType = $listType;
        $this->nodeFactory = new NodeFactory();
    }

    /**
     * @param T $value
     * @return void
     */
    public function add(string|int $value): void
    {
        Validator::validateValueType($value, $this->listType);

        $node = $this->nodeFactory->create($value);

        Validator::validateValueDuplication($this, $node);

        $node->setNext(null);

        if ($this->head === null) {
            $this->head = $node;
            $this->count++;
            return;
        }

        if (($node->getValue() <=> $this->head->getValue()) <= 0) {
            $node->setNext($this->head);
            $this->head = $node;
            $this->count++;
            return;
        }

        $current = $this->head;
        while ($current->getNext() !== null && ($current->getNext()->getValue() <=> $node->getValue()) < 0) {
            $current = $current->getNext();
        }

        $node->setNext($current->getNext());
        $current->setNext($node);
        $this->count++;
    }

    /**
     * @param T $value
     * @return void
     */
    public function remove(string|int $value): void
    {
        Validator::validateValueType($value, $this->listType);

        $prev = null;
        $current = $this->head;
        while ($current !== null) {
            if ($current->getValue() === $value) {
                if ($prev === null) {
                    $this->head = $current->getNext();
                } else {
                    $prev->setNext($current->getNext());
                }

                $current->setNext(null);
                $this->count--;
                return;
            }
            $prev = $current;
            $current = $current->getNext();
        }

        throw new RuntimeException(sprintf('Node with value %s not found in the list', $value));
    }

    /**
     * @param T $value
     * @return NodeInterface<T>|null
     */
    public function search(string|int $value): ?NodeInterface
    {
        Validator::validateValueType($value, $this->listType);

        $current = $this->head;
        while ($current !== null) {
            $comparison = $current->getValue() <=> $value;

            if ($comparison === 0) {
                return $current;
            }

            if ($comparison > 0) {
                return null;
            }

            $current = $current->getNext();
        }

        return null;
    }

    /**
     * @return Traversable<int, NodeInterface<T>>
     */
    public function getIterator(): Traversable
    {
        return $this->generator();
    }

    /**
     * @return array<int, T>
     */
    public function toArray(): array
    {
        $result = [];
        $current = $this->head;
        while ($current !== null) {
            $result[] = $current->getValue();
            $current = $current->getNext();
        }

        return $result;
    }

    /**
     * @return int
     */
    public function count(): int
    {
        return $this->count;
    }

    /**
     * @return Generator<int, NodeInterface<T>>
     */
    private function generator(): Generator
    {
        $current = $this->head;
        while ($current !== null) {
            yield $current;
            $current = $current->getNext();
        }
    }
}
