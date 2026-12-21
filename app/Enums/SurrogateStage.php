<?php

namespace App\Enums;

use App\Enums\Concerns\HasOrderedCases;

/**
 * Pipeline stages of a surrogate, in the order a journey moves through them.
 */
enum SurrogateStage: string
{
    use HasOrderedCases;

    case Applied = 'applied';
    case Screening = 'screening';
    case Approved = 'approved';
    case Matched = 'matched';
    case Pregnant = 'pregnant';
    case Delivered = 'delivered';
    case Inactive = 'inactive';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function tone(): string
    {
        return match ($this) {
            self::Applied => 'blue',
            self::Screening => 'amber',
            self::Approved => 'teal',
            self::Matched => 'brand',
            self::Pregnant => 'violet',
            self::Delivered => 'green',
            self::Inactive => 'gray',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Applied => 'Your application has been received.',
            self::Screening => 'Medical records, background check and psych evaluation.',
            self::Approved => 'You are approved and your profile is ready for matching.',
            self::Matched => 'You have been matched with intended parents.',
            self::Pregnant => 'Transfer was successful. Congratulations!',
            self::Delivered => 'The journey is complete. Thank you!',
            self::Inactive => 'Your profile is currently inactive.',
        };
    }

    /**
     * @return list<self>
     */
    public static function journeySteps(): array
    {
        return array_values(array_filter(self::cases(), fn (self $stage): bool => $stage !== self::Inactive));
    }
}
