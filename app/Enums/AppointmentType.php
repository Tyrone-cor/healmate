<?php

namespace App\Enums;

enum AppointmentType: string
{
    case FaceToFace = 'face_to_face';
    case Online = 'online';
}
