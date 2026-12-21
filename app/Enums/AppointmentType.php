<?php

namespace App\Enums;

use App\Enums\Concerns\HasOrderedCases;

enum AppointmentType: string
{
    use HasOrderedCases;

    case Intake = 'intake';
    case Prescreen = 'prescreen';
    case MatchCall = 'match_call';
    case Medical = 'medical';
    case Legal = 'legal';
    case CheckIn = 'check_in';

    public function label(): string
    {
        return match ($this) {
            self::Intake => 'Intake call',
            self::Prescreen => 'Prescreen call',
            self::MatchCall => 'Match call',
            self::Medical => 'Medical appointment',
            self::Legal => 'Legal consultation',
            self::CheckIn => 'Check-in',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Intake => 'blue',
            self::Prescreen => 'amber',
            self::MatchCall => 'brand',
            self::Medical => 'teal',
            self::Legal => 'violet',
            self::CheckIn => 'green',
        };
    }
}
