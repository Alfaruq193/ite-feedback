<?php

namespace App\Enums;

enum SatisfactionScore: int
{
    case TidakPuas = 1;
    case Puas = 2;
    case SangatPuas = 3;

    public function label(): string
    {
        return match ($this) {
            self::TidakPuas => 'Tidak Puas',
            self::Puas => 'Puas',
            self::SangatPuas => 'Sangat Puas',
        };
    }
}
