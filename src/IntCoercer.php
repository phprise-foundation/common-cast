<?php

declare(strict_types=1);

namespace Phprise\Common\Cast;

use RuntimeException;

final class IntCoercer implements TypeCoercerInterface
{
    #[\Override]
    public function supports(string $typeName): bool
    {
        return $typeName === 'int';
    }

    #[\Override]
    public function coerce(mixed $value): mixed
    {
        if (is_int($value)) {
            return $value;
        }

        if (is_numeric($value) && !is_float($value)) {
            return (int) $value;
        }

        throw new RuntimeException("Cannot coerce value to int: " . var_export($value, true));
    }
}
