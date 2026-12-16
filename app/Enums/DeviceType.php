<?php

namespace App\Enums;

enum DeviceType: string
{
    case Laptop = 'Laptop';
    case PcDesktop = 'PC Desktop';
    case PrinterScanner = 'Printer/Scanner';
    case JaringanWifi = 'Jaringan/WiFi';
    case HpTablet = 'HP/Tablet';
    case Lainnya = 'Lainnya';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(
            static fn (self $case): string => $case->value,
            self::cases(),
        );
    }
}
