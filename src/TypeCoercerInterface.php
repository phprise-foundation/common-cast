<?php

declare(strict_types=1);

namespace Phprise\Common\Cast;

interface TypeCoercerInterface
{
    public function supports(string $typeName): bool;
    public function coerce(mixed $value): mixed;
}
