<?php

declare(strict_types=1);

namespace Oleksandr\SortedList;

use InvalidArgumentException;
use Oleksandr\SortedList\Nodes\NodeInterface;
use TypeError;

class Validator
{
    /**
     * @param mixed $providedType
     * @param array $allowedTypes
     * @return void
     * @throws InvalidArgumentException
     */
    public static function validateAllowedTypes(mixed $providedType, array $allowedTypes): void
    {
        if (false === in_array($providedType, $allowedTypes, true)) {
            throw new InvalidArgumentException("Invalid list type: $providedType");
        }
    }

    /**
     * @param CustomLinkedList $list
     * @param NodeInterface $node
     * @return void
     * @throws InvalidArgumentException
     */
    public static function validateValueDuplication(CustomLinkedList $list, NodeInterface $node)
    {
        if ($list->search($node->getValue()) !== null) {
            throw new InvalidArgumentException('Node with this value already exists in the list');
        }
    }

    /**
     * @param string|int $value
     * @param string $expectedType
     * @return void
     * @throws TypeError
     */
    public static function validateValueType(string|int $value, string $expectedType): void
    {
        if (gettype($value) !== $expectedType) {
            throw new TypeError(
                sprintf(
                    "Expected value type: %s, but found: %s",
                    $expectedType,
                    gettype($value)
                )
            );
        }
    }
}
