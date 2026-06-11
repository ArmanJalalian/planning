<?php

namespace App\Enums;

enum Height: int
{
    case MAX_HEIGHT_DIFF_WITHIN_ROW = 3;

    case MAX_HEIGHT_DIFF_BETWEEN_ROWS = 5;
}
