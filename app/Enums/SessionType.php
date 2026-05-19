<?php

namespace App\Enums;

enum SessionType: string
{
    case Video = 'video';
    case Assignment = 'assignment';
    case Exam = 'exam';
}
