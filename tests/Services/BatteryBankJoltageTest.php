<?php

namespace Tests\Services;

use App\Services\BatteryBankJoltage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BatteryBankJoltageTest extends TestCase
{
    private BatteryBankJoltage $batteryBankJoltage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->batteryBankJoltage = new BatteryBankJoltage();
    }

    #[Test]
    public function itFindsTheHighestJoltageForPart1(): void
    {
        $this->assertEquals(98, $this->batteryBankJoltage->largestJoltage('987654321111111'));
        $this->assertEquals(89, $this->batteryBankJoltage->largestJoltage('811111111111119'));
        $this->assertEquals(78, $this->batteryBankJoltage->largestJoltage('234234234234278'));
        $this->assertEquals(92, $this->batteryBankJoltage->largestJoltage('818181911112111'));
    }


    #[Test]
    public function itFindsTheHighestJoltageForPart2(): void
    {
        $this->assertEquals(987654321111, $this->batteryBankJoltage->largestJoltage('987654321111111', 12));
        $this->assertEquals(811111111119, $this->batteryBankJoltage->largestJoltage('811111111111119', 12));
        $this->assertEquals(434234234278, $this->batteryBankJoltage->largestJoltage('234234234234278', 12));
        $this->assertEquals(888911112111, $this->batteryBankJoltage->largestJoltage('818181911112111', 12));

    }
}
