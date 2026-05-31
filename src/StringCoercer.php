<?php

declare(strict_types=1);

namespace Phprise\Common\Cast;

use RuntimeException;
use Stringable;

final class StringCoercer implements TypeCoercerInterface
{
    #[\Override]
    public function supports(string $typeName): bool
    {
        return $typeName === 'string';
    }

    #[\Override]
    public function coerce(mixed $value): mixed
    {
        if (is_string($value)) {
            return $value;
        }

        if (is_scalar($value) || $value instanceof Stringable) {
            return (string) $value;
        }

        throw new RuntimeException("Cannot coerce value to string: " . gettype($value));
    }
}
