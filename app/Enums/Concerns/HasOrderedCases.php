<?php

namespace App\Enums\Concerns;

/**
 * Lets enums whose cases are declared in progression order compare positions.
 */
trait HasOrderedCases
{
    public function position(): int
    {
        return (int) array_search($this, self::cases(), true);
    }

    public function isBefore(self $other): bool
    {
        return $this->position() < $other->position();
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case): array => [$case->value => $case->label()])->all();
    }
}
