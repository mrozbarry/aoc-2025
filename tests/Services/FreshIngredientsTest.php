<?php

namespace Tests\Services;

use App\Range;
use App\Services\FreshIngredients;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FreshIngredientsTest extends TestCase
{
    private FreshIngredients $freshIngredients;

    protected function setUp(): void
    {
        parent::setUp();

        $this->freshIngredients = new FreshIngredients();
    }

    #[Test]
    public function itHandlesTheSampleInput(): void
    {
        $this->freshIngredients->parse(<<<INPUT
3-5
10-14
16-20
12-18

1
5
8
11
17
32
INPUT
        );
        $this->assertEquals(['3-5', '10-14', '16-20', '12-18'], $this->freshIngredients->ranges);
        $this->assertEquals([1, 5, 8, 11, 17, 32], $this->freshIngredients->ingredientIds);

        $this->assertEquals(3, $this->freshIngredients->countFreshIngredients());

        $this->assertEquals(
            [
                '3-5',
                '10-20',
            ],
            collect($this->freshIngredients->simplifyRanges())->map(fn(Range $r) => (string)$r)->toArray()
        );
    }


    #[Test]
    public function itHandlesRangeOfOne(): void
    {
        $this->freshIngredients
            ->addRange('1-1')
            ->addRange('1-1')
            ->addRange('1-2')
            ->addRange('1-2')
            ->addRange('1-2')
            ->addRange('0-2');

        $this->assertEquals(
            ['0-2'],
            collect($this->freshIngredients->simplifyRanges())
                ->map(fn(Range $r) => (string)$r)->toArray()
        );
    }

    #[Test]
    public function itHandlesAllRangeOverlaps(): void
    {
        $this->assertEquals(
            ['1-4'],
            collect($this->freshIngredients->addRange('3-4')->addRange('1-3')->simplifyRanges())
                ->map(fn(Range $r) => (string)$r)->toArray()
        );

    }


}
