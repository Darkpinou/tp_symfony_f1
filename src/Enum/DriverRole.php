<?php

namespace App\Enum;

enum DriverRole: string
{
    case Starter = 'titulaire';
    case Reserve = 'reserviste';
}