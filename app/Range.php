<?php

namespace App;

readonly class Range
{
    public static function fromString(string $range): self
    {
        list($min, $max) = explode('-', $range);
        return new self((int)$min, (int)$max);
    }

    public function __construct(public int $min, public int $max)
    {
    }

    public function contains(int $value): bool
    {
        return $value >= $this->min && $value <= $this->max;
    }

    public function hasOverlapWith(Range $other): bool
    {
        return $this->contains($other->min)
            || $this->contains($other->max)
            || $other->contains($this->min)
            || $other->contains($this->max);
    }

    public function combineWith(Range $other): static
    {
        return new self(min($this->min, $other->min), max($this->max, $other->max));
    }

    public function length(): int
    {
        return abs($this->max - $this->min) + 1;
    }


    public function __toString(): string
    {
        return "{$this->min}-{$this->max}";
    }
}
