<?php

namespace App\DataTransferObjects;

class BatteryJoltageRef
{
    public function __construct(public string $batteryBank, public int $index, public int $value)
    {
    }
}
