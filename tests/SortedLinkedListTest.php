<?php

declare(strict_types=1);

namespace Oleksandr\SortedList\Tests;

use InvalidArgumentException;
use Oleksandr\SortedList\Nodes\Node;
use Oleksandr\SortedList\SortedLinkedList;
use PHPUnit\Framework\TestCase;

class SortedLinkedListTest extends TestCase
{
    public function testAddSingleNodeToEmptyList(): void
    {
        $list = new SortedLinkedList('integer');
        $node = new Node(5);

        $list->add($node);

        $this->assertSame([$node->getValue()], $list->toArray());
    }

    public function testAddMultipleNodesSorted(): void
    {
        $list = new SortedLinkedList('integer');
        $node1 = new Node(10);
        $node2 = new Node(5);
        $node3 = new Node(15);

        $list->add($node1);
        $list->add($node2);
        $list->add($node3);

        $this->assertSame([5, 10, 15], $list->toArray());
    }

    public function testAddDuplicateNodeThrowsException(): void
    {
        $list = new SortedLinkedList('integer');
        $node = new Node(5);

        $list->add($node);

        $this->expectException(InvalidArgumentException::class);
        $list->add(new Node(5));
    }

    public function testRemoveNodeFromList(): void
    {
        $list = new SortedLinkedList('integer');
        $node1 = new Node(5);
        $node2 = new Node(10);
        $node3 = new Node(15);

        $list->add($node1);
        $list->add($node2);
        $list->add($node3);

        $list->remove($node2);

        $this->assertSame([5, 15], $list->toArray());
    }

    public function testRemoveNonExistingNodeThrowsException(): void
    {
        $list = new SortedLinkedList('integer');
        $node1 = new Node(5);
        $node2 = new Node(10);

        $list->add($node1);

        $this->expectException(\RuntimeException::class);
        $list->remove($node2);
    }

    public function testRemoveNodeFromEmptyListThrowsException(): void
    {
        $list = new SortedLinkedList('integer');
        $node = new Node(5);

        $this->expectException(\RuntimeException::class);
        $list->remove($node);
    }

    public function testSearchExistingValueReturnsNode(): void
    {
        $list = new SortedLinkedList('integer');
        $node1 = new Node(10);
        $node2 = new Node(5);
        $node3 = new Node(15);

        $list->add($node1);
        $list->add($node2);
        $list->add($node3);

        $result = $list->search(10);
        $this->assertNotNull($result);
        $this->assertSame($node1, $result);
    }

    public function testSearchNonExistingValueReturnsNull(): void
    {
        $list = new SortedLinkedList('integer');
        $node1 = new Node(10);
        $node2 = new Node(5);
        $node3 = new Node(15);

        $list->add($node1);
        $list->add($node2);
        $list->add($node3);

        $result = $list->search(20);
        $this->assertNull($result);
    }

    public function testSearchInMultipleNodeListReturnsFirstOccurrence(): void
    {
        $list = new SortedLinkedList('integer');
        $node1 = new Node(10);
        $node2 = new Node(5);
        $node3 = new Node(15);

        $list->add($node1);
        $list->add($node2);
        $list->add($node3);

        $result = $list->search(5);
        $this->assertNotNull($result);
        $this->assertSame($node2, $result);
    }

    public function testToArrayWithSingleNode(): void
    {
        $list = new SortedLinkedList('integer');
        $node = new Node(42);

        $list->add($node);

        $this->assertSame([42], $list->toArray());
    }

    public function testCountAfterAddingNodes(): void
    {
        $list = new SortedLinkedList('integer');
        $node1 = new Node(10);
        $node2 = new Node(5);

        $list->add($node1);
        $list->add($node2);

        $this->assertSame(2, $list->count());
    }
}
