<?php

namespace App\Enums;

use App\Enums\Concerns\HasOrderedCases;

/**
 * Status of a match between a surrogate and intended parents.
 */
enum JourneyStatus: string
{
    use HasOrderedCases;

    case Proposed = 'proposed';
    case Legal = 'legal';
    case Medical = 'medical';
    case Pregnant = 'pregnant';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Proposed => 'Proposed',
            self::Legal => 'Legal & contracts',
            self::Medical => 'Medical & transfer',
            self::Pregnant => 'Pregnant',
            self::Delivered => 'Delivered',
            self::Cancelled => 'Cancelled',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Proposed => 'blue',
            self::Legal => 'amber',
            self::Medical => 'teal',
            self::Pregnant => 'violet',
            self::Delivered => 'green',
            self::Cancelled => 'gray',
        };
    }

    public function isActive(): bool
    {
        return ! in_array($this, [self::Delivered, self::Cancelled], true);
    }

    public function surrogateStage(): SurrogateStage
    {
        return match ($this) {
            self::Proposed, self::Legal, self::Medical => SurrogateStage::Matched,
            self::Pregnant => SurrogateStage::Pregnant,
            self::Delivered => SurrogateStage::Delivered,
            self::Cancelled => SurrogateStage::Approved,
        };
    }

    public function parentStage(): ParentStage
    {
        return match ($this) {
            self::Proposed, self::Legal, self::Medical => ParentStage::Matched,
            self::Pregnant => ParentStage::Expecting,
            self::Delivered => ParentStage::Completed,
            self::Cancelled => ParentStage::Matching,
        };
    }

    /**
     * @return list<self>
     */
    public static function steps(): array
    {
        return array_values(array_filter(self::cases(), fn (self $status): bool => $status !== self::Cancelled));
    }
}
