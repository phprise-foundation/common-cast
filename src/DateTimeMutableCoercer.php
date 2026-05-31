<?php

declare(strict_types=1);

namespace Phprise\Common\Cast;

use DateTime;
use RuntimeException;

final class DateTimeMutableCoercer implements TypeCoercerInterface
{
    #[\Override]
    public function supports(string $typeName): bool
    {
        return $typeName === \DateTime::class;
    }

    #[\Override]
    public function coerce(mixed $value): mixed
    {
        if ($value instanceof DateTime) {
            return $value;
        }

        if (!is_string($value)) {
            throw new RuntimeException("Cannot coerce non-string value to DateTime.");
        }

        return new DateTime($value);
    }
}
