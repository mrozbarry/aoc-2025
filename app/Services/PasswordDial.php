<?php

namespace App\Services;

use Illuminate\Support\Str;

class PasswordDial
{
    protected int $value = 50;
    protected array $hits = [];

    protected bool $recordAllHits = false;

    protected string $instruction = '';

    public array $history = [];

    public function recordAllHits(bool $toggle): self
    {
        $this->recordAllHits = $toggle;
        return $this;
    }

    public function addHit(int $value, bool $more = false): self
    {
        if ($this->recordAllHits || !$more) {
            $this->hits[] = $value;
        }

        return $this;
    }

    public function set(int $value, bool $more = false): self
    {
        $this->value = $this->normalize($value);
        $this->history [] = [$this->instruction, $this->value];
        return $this->addHit($this->value, $more);
    }

    public function reset(): self
    {
        $this->hits = [];
        return $this->set(50);
    }

    public function right(int $remaining): self
    {
        for ($counter = 0; $counter < $remaining - 1; $counter++) {
            $this->set($this->value + 1, true);
        }
        return $this->set($this->value + 1);
    }

    public function left(int $remaining): self
    {
        for ($counter = 0; $counter < $remaining - 1; $counter++) {
            $this->set($this->value - 1, true);
        }
        return $this->set($this->value - 1);
    }

    protected function normalize(int $value): int
    {
        if ($value < 0) {
            return $this->normalize($value + 100);
        }

        if ($value > 99) {
            return $this->normalize($value - 100);
        }

        return $value;
    }

    public function rotate(string $instruction): self
    {
        $direction = strtolower(Str::charAt($instruction, 0));
        $amount = (int)Str::substr($instruction, 1);

        $this->instruction = $instruction;

        return match ($direction) {
            'l' => $this->left($amount),
            'r' => $this->right($amount),
            default => $this,
        };
    }

    public function run(array $instructions): self
    {
        foreach ($instructions as $instruction) {
            $this->rotate($instruction);
        }
        return $this;
    }

    public function getHits(): array
    {
        return $this->hits;
    }

    public function countHits(int $value): int
    {
        return collect($this->hits)
            ->filter(fn ($v) => $v === $value)
            ->count();
    }
}
