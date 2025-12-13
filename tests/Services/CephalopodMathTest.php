<?php

namespace Tests\Services;

use App\Services\CephalopodMath;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CephalopodMathTest extends TestCase
{
    protected CephalopodMath $math;

    protected function setUp(): void
    {
        parent::setUp();

        $this->math = new CephalopodMath();
    }

    #[Test]
    public function itParsesTheSampleData(): void
    {
        $this->math->parse(<<<INPUT
123 328  51 64
 45 64  387 23
  6 98  215 314
*   +   *   +
INPUT
);
        $this->assertEquals(['123', ' 45', '  6'], $this->math->problems[0]->numbers);
        $this->assertEquals([123, 45, 6], $this->math->problems[0]->getNumbers());
        $this->assertEquals('*', $this->math->problems[0]->operator);
        $this->assertEquals(33210, $this->math->problems[0]->solve());

        $this->assertEquals(['328', '64 ', '98 '], $this->math->problems[1]->numbers);
        $this->assertEquals('+', $this->math->problems[1]->operator);
        $this->assertEquals(490, $this->math->problems[1]->solve());

        $this->assertEquals([' 51', '387', '215'], $this->math->problems[2]->numbers);
        $this->assertEquals('*', $this->math->problems[2]->operator);
        $this->assertEquals(4243455, $this->math->problems[2]->solve());

        $this->assertEquals(['64 ', '23 ', '314'], $this->math->problems[3]->numbers);
        $this->assertEquals('+', $this->math->problems[3]->operator);
        $this->assertEquals(401, $this->math->problems[3]->solve());

        $this->assertEquals(4277556, $this->math->total());
    }


    #[Test]
    public function itParsesNumbersRightToLeftTopToBottom(): void
    {
        $this->math->parse(<<<INPUT
123 328  51 64
 45 64  387 23
  6 98  215 314
*   +   *   +
INPUT
        );
        $this->assertEquals([356, 24, 1], $this->math->problems[0]->getNumbers(true));
        $this->assertEquals(8544, $this->math->problems[0]->solve(true));

        $this->assertEquals([8, 248, 369], $this->math->problems[1]->getNumbers(true));
        $this->assertEquals(625, $this->math->problems[1]->solve(true));

        $this->assertEquals([175, 581, 32], $this->math->problems[2]->getNumbers(true));
        $this->assertEquals(3253600, $this->math->problems[2]->solve(true));
//
        $this->assertEquals([4, 431, 623], $this->math->problems[3]->getNumbers(true));
        $this->assertEquals(1058, $this->math->problems[3]->solve(true));
//
        $this->assertEquals(3263827, $this->math->total(true));
    }
}
