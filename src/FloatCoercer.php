<?php

declare(strict_types=1);

namespace Phprise\Common\Cast;

use RuntimeException;

final class FloatCoercer implements TypeCoercerInterface
{
    #[\Override]
    public function supports(string $typeName): bool
    {
        return $typeName === 'float';
    }

    #[\Override]
    public function coerce(mixed $value): mixed
    {
        if (is_float($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        throw new RuntimeException("Cannot coerce value to float: " . var_export($value, true));
    }
}
