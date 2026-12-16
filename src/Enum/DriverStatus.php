<?php

namespace App\Enum;

enum DriverStatus: string
{
    case Active = 'actif';
    case Suspended = 'suspendu';
}