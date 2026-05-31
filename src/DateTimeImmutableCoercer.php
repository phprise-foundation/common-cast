<?php

declare(strict_types=1);

namespace Phprise\Common\Cast;

use DateTimeImmutable;
use DateTimeInterface;
use RuntimeException;

final class DateTimeImmutableCoercer implements TypeCoercerInterface
{
    #[\Override]
    public function supports(string $typeName): bool
    {
        return is_a($typeName, DateTimeInterface::class, true)
            && $typeName !== \DateTime::class;
    }

    #[\Override]
    public function coerce(mixed $value): mixed
    {
        if ($value instanceof DateTimeInterface) {
            return $value;
        }

        if (!is_string($value)) {
            throw new RuntimeException("Cannot coerce non-string value to DateTimeImmutable.");
        }

        return new DateTimeImmutable($value);
    }
}
