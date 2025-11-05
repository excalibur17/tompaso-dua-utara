<?php

namespace App\Helpers;

class MathHelper
{
    // Method statis untuk menghitung persentase
    public static function calculatePercent($value, $total)
    {
        if ($total <= 0) {
            return 0;
        }
        return round(($value / $total) * 100, 1);
    }
}