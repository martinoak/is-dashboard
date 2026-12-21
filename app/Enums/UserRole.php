<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Surrogate = 'surrogate';
    case Parent = 'parent';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Agency admin',
            self::Surrogate => 'Surrogate',
            self::Parent => 'Intended parent',
        };
    }

    public function homeRoute(): string
    {
        return $this === self::Admin ? 'admin.dashboard' : 'portal.dashboard';
    }
}
