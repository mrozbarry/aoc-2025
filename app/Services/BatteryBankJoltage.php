<?php

namespace App\Services;

class BatteryBankJoltage
{
    public function largestJoltage(string $batteryPack, int $batteryCount = 2): int
    {
        $firstIndex = 0;
        $batteries = [];
        for ($remaining = $batteryCount; $remaining > 0; $remaining--) {
            for ($number = 9; $number >= 0; $number--) {
                $index = strpos($batteryPack, $number, $firstIndex);
                if ($index === false) continue; // Number not found
                if ((strlen($batteryPack) - $index) < $remaining) continue; // Prevents full count
                $firstIndex = $index + 1;
                $batteries [] = $number;
                break;
            }
        }

        return (int)implode('', $batteries);
    }

}
