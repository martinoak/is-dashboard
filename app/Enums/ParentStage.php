<?php

namespace App\Enums;

use App\Enums\Concerns\HasOrderedCases;

/**
 * Pipeline stages of intended parents, in the order a journey moves through them.
 */
enum ParentStage: string
{
    use HasOrderedCases;

    case Inquiry = 'inquiry';
    case Consultation = 'consultation';
    case Matching = 'matching';
    case Matched = 'matched';
    case Expecting = 'expecting';
    case Completed = 'completed';
    case Inactive = 'inactive';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function tone(): string
    {
        return match ($this) {
            self::Inquiry => 'blue',
            self::Consultation => 'amber',
            self::Matching => 'teal',
            self::Matched => 'brand',
            self::Expecting => 'violet',
            self::Completed => 'green',
            self::Inactive => 'gray',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Inquiry => 'We received your inquiry and will reach out shortly.',
            self::Consultation => 'Consultation, agreements and embryo planning.',
            self::Matching => 'You can browse surrogate profiles and express interest.',
            self::Matched => 'You have been matched with your surrogate.',
            self::Expecting => 'Your surrogate is pregnant. Congratulations!',
            self::Completed => 'Welcome to parenthood!',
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
