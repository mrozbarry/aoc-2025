<?php

namespace Tests\Services;

use App\Services\PasswordDial;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PasswordDialTest extends TestCase
{
    private PasswordDial $passwordDial;

    protected function setUp(): void
    {
        parent::setUp();

        $this->passwordDial = new PasswordDial();

        $this->sample = explode(PHP_EOL, <<<SAMPLE
L68
L30
R48
L5
R60
L55
L1
L99
R14
L82
SAMPLE
        );
    }


    #[Test]
    public function itRotatesLeft(): void
    {
        $this->passwordDial
            ->reset()
            ->rotate('L1');

        $this->assertEquals([50, 49], $this->passwordDial->getHits());
    }

    #[Test]
    public function itChecksOnlyWhenDialIsExactlyZero()
    {
        $this->passwordDial
            ->reset()
            ->run($this->sample);

        $this->assertEquals([
            50,
            82,
            52,
            0,
            95,
            55,
            0,
            99,
            0,
            14,
            32,
        ], $this->passwordDial->getHits());

        $this->assertEquals(3, $this->passwordDial->countHits(0));
    }


    #[Test]
    public function itChecksAnyPassOfZero(): void
    {
        $this->passwordDial
            ->reset()
            ->recordAllHits(true)
            ->run($this->sample);

        $this->assertEquals(6, $this->passwordDial->countHits(0));
    }
}
