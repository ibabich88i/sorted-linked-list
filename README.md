# Sorted Linked List (PHP)

A small PHP 8.3+ library that implements a **sorted singly linked list** for `integer` or `string` values.

- Keeps elements **sorted on insert** (ascending)
- Prevents **duplicate values**
- Supports `Countable` and `IteratorAggregate` (so you can `count()` it and `foreach` it)

## Requirements

- PHP `^8.3`

## Installation
Modify your project's composer.json.
Add a repositories section pointing to GitHub URL.
```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/ibabich88i/sorted-linked-list"
    }
  ],
  "require": {
    "ibabich88i/sorted-linked-list": "dev-main"
  }
}
```
Run the command:
```bash
composer update
```

## Usage

### Choose list type

The list is configured with a type on construction:

- `'integer'`
- `'string'`

If you pass anything else, an `InvalidArgumentException` is thrown.

```php
<?php

use Oleksandr\SortedList\SortedLinkedList;

$list = new SortedLinkedList('integer');
```

### Add nodes

`add()` inserts a node into the correct position (ascending order).

Rules:
- Node value type must match the list type (`TypeError` otherwise)
- Duplicate values are not allowed (`InvalidArgumentException` otherwise)

```php
<?php

use Oleksandr\SortedList\SortedLinkedList;
use Oleksandr\SortedList\Nodes\Node;

$list = new SortedLinkedList('integer');

$list->add(new Node(10));
$list->add(new Node(5));
$list->add(new Node(7));

// Values are sorted internally: [5, 7, 10]
```

### Remove nodes

`remove()` removes the exact `Node` instance from the list. If the node is not found, a `RuntimeException` is thrown.

```php
<?php

$node = new Node(7);
$list->add($node);

$list->remove($node);
```

### Search

`search()` finds a node by value and returns it or `null`.

```php
<?php

$found = $list->search(10); // NodeInterface|null
```

### Iterate and count

```php
<?php

foreach ($list as $node) {
    echo $node->getValue(), PHP_EOL;
}

echo count($list); // Countable
```

### Convert to array

```php
<?php

$values = $list->toArray();
```

## API Overview

- `SortedLinkedList::__construct(string $listType)`
- `SortedLinkedList::add(NodeInterface $node): void`
- `SortedLinkedList::remove(NodeInterface $node): void`
- `SortedLinkedList::search(string|int $value): ?NodeInterface`
- `SortedLinkedList::toArray(): array`
- `SortedLinkedList::count(): int`
- `SortedLinkedList::getIterator(): Traversable`

Nodes:

- `Node::__construct(string|int $value)`
- `Node::getValue(): string|int`
- `Node::getNext(): ?NodeInterface`
- `Node::setNext(?NodeInterface $node): void`

## Exceptions

- `InvalidArgumentException`
  - Invalid list type
  - Duplicate value on insert
- `TypeError`
  - Node value type does not match list type
- `RuntimeException`
  - Attempted to remove a node that is not present

## Testing

```bash
composer test
```
