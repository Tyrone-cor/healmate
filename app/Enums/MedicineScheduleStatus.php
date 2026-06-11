<?php

namespace App\Enums;

enum MedicineScheduleStatus: string
{
    case Pending = 'pending';
    case Taken = 'taken';
    case Missed = 'missed';
    case Skipped = 'skipped';
    case Snoozed = 'snoozed';
}
