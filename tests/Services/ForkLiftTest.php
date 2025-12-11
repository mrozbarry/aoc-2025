<?php

namespace Tests\Services;

use App\Services\ForkLift;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ForkLiftTest extends TestCase
{
    #[Test]
    public function itCompletesSampleData(): void
    {
        $forkLift = (new ForkLift())
            ->parse(<<<ROLLS
..@@.@@@@.
@@@.@.@.@@
@@@@@.@.@@
@.@@@@..@.
@@.@@@@.@@
.@@@@@@@.@
.@.@.@.@@@
@.@@@.@@@@
.@@@@@@@@.
@.@.@@@.@.
ROLLS
            );
        $count = $forkLift->countRollsThatCanBeRemoved();
        $this->assertEquals([
            '..XX.XX@X.',
            'X@@.@.@.@@',
            '@@@@@.X.@@',
            '@.@@@@..@.',
            'X@.@@@@.@X',
            '.@@@@@@@.@',
            '.@.@.@.@@@',
            'X.@@@.@@@@',
            '.@@@@@@@@.',
            'X.X.@@@.X.',
        ], $forkLift->processed);
        $this->assertEquals(13, $count);
    }


    #[Test]
    public function itHandles1x1WithOneRoll(): void
    {
        $forkLift = (new ForkLift())
            ->parse('@');
        $this->assertEquals(1, $forkLift->countRollsThatCanBeRemoved());
    }

    #[Test]
    #[DataProvider('providesOneIn3x3')]
    public function itHandles3x3WithOneRoll(int $x, int $y): void
    {
        $forkLift = (new ForkLift())
            ->empty(3, 3)
            ->placeRoll($x, $y);

        $this->assertEquals(1, $forkLift->countRollsThatCanBeRemoved());
    }


    public static function providesOneIn3x3(): array
    {
        return [
            'tl' => [0, 0],
            'tc' => [1, 0],
            'tr' => [2, 0],

            'ml' => [0, 1],
            'mc' => [1, 1],
            'mr' => [2, 1],

            'bl' => [0, 2],
            'bc' => [1, 2],
            'br' => [2, 2],
        ];
    }

    #[Test]
    public function itCountsThreeAdjacentRolls(): void
    {
        $forkLift = (new ForkLift())
            ->empty(3, 3)
            ->placeRoll(0, 0)
            ->placeRoll(1, 0)
            ->placeRoll(0, 1);

        $this->assertEquals(3, $forkLift->countRollsThatCanBeRemoved());
    }


    #[Test]
    public function itCountsFourAdjacentRolls(): void
    {
        $forkLift = (new ForkLift())
            ->empty(3, 3)
            ->placeRoll(0, 0)
            ->placeRoll(1, 0)
            ->placeRoll(1, 1)
            ->placeRoll(0, 1);

        $this->assertEquals(4, $forkLift->countRollsThatCanBeRemoved());
    }


    #[Test]
    public function itDoesNotCountRollWithFiveAdjacents(): void
    {
        $forkLift = (new ForkLift())
            ->fromRows([
                '.@@',
                '@@@',
                '.@.',
            ]);

        $count = $forkLift->countRollsThatCanBeRemoved();

        $this->assertEquals([
            '.@X',
            'X@@',
            '.X.',
        ], $forkLift->processed);

        $this->assertEquals(3, $count);
    }


    #[Test]
    public function itCanRecursivelyBuildAFollowup(): void
    {
        $forkLift = (new ForkLift())
            ->fromRows([
                '.@@',
                '@@@',
                '.@.',
            ]);

        $forkLift->countRollsThatCanBeRemoved();

        $this->assertEquals([
            '.@X',
            'X@@',
            '.X.',
        ], $forkLift->processed);

        $nextForklift = $forkLift->fromProcessed();
        $this->assertEquals([
            '.@.',
            '.@@',
            '...',
        ], $nextForklift->rows);
        $this->assertEquals(3, $forkLift->countRollsThatCanBeRemoved());
    }
}
