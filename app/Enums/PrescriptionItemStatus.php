<?php

namespace App\Enums;

enum PrescriptionItemStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Stopped = 'stopped';
}
