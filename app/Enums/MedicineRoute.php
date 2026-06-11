<?php

namespace App\Enums;

enum MedicineRoute: string
{
    case Oral = 'oral';
    case Topical = 'topical';
    case Injection = 'injection';
    case Inhalation = 'inhalation';
    case Other = 'other';
}
