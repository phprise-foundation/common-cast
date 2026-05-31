<?php

declare(strict_types=1);

namespace Phprise\Common\Cast;

use RuntimeException;

final class BoolCoercer implements TypeCoercerInterface
{
    #[\Override]
    public function supports(string $typeName): bool
    {
        return $typeName === 'bool';
    }

    #[\Override]
    public function coerce(mixed $value): mixed
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_string($value)) {
            return in_array(strtolower($value), ['true', '1'], true);
        }

        return (bool) $value;
    }
}
