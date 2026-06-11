<?php

namespace App\Enums;

enum Experience: int
{
    case LOW_EXPERIENCE_THRESHOLD = 40;
    case HIGH_EXPERIENCE_THRESHOLD = 200;
    case MINIMUM_MEAN_EXPERIENCE = 50;
}
