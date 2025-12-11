<?php

namespace App\Services;

class ForkLift
{
    public array $rows = [];
    public array $processed = [];

    public function parse(string $content): self
    {
        return $this->fromRows(explode(PHP_EOL, $content));
    }

    public function fromRows(array $rows): self
    {
        $transformed = collect($rows)
            ->map(fn (string $row) => preg_replace('/[^@]/', '.', $row))
            ->toArray();
        $this->rows = $transformed;
        $this->processed = $transformed;
        return $this;
    }

    public function empty(int $width, int $height): self
    {
        return $this->fromRows(collect()->times($height)->map(fn() => str_repeat('.', $width))->toArray());
    }

    public function placeRoll(int $x, int $y): self
    {
        if (isset($this->rows[$y]) && isset($this->rows[$y][$x])) {
            $this->rows[$y][$x] = '@';
        }
        $this->processed = [...$this->rows];
        return $this;
    }

    public function markRoll(int $x, int $y): self
    {
        $this->processed[$y][$x] = 'X';
        return $this;
    }

    public function countRollsThatCanBeRemoved(int $maxAdjacent = 4): int
    {
        $count = 0;
        foreach ($this->rows as $y => $row) {
            for ($x = 0; $x < strlen($row); $x++) {
                if (!$this->isRoll($x, $y) || !$this->canPickRoll($x, $y, $maxAdjacent)) {
                    continue;
                }
                $count += 1;
                $this->markRoll($x, $y);
            }
        }

        return $count;
    }

    protected function isRoll(int $x, int $y): bool
    {
        if ($x < 0 || $y < 0) {
            return false;
        }
        if ($x >= strlen($this->rows[0]) || $y >= count($this->rows)) {
            return false;
        }
        $row = $this->rows[$y] ?? null;
        if (!$row) {
            return false;
        }
        $spot = $row[$x] ?? null;
        return $spot === '@';
    }

    public function canPickRoll(int $x, int $y, int $maxAdjacents): bool
    {
        return count($this->neighbours($x, $y)) < $maxAdjacents;
    }

    public function neighbours(int $x, int $y): array
    {
        $neighbours = [];
        for ($py = -1; $py <= 1; $py++) {
            for ($px = -1; $px <= 1; $px++) {
                if ($py === 0 && $px == 0) continue;
                if (!$this->isRoll($x + $px, $y + $py)) continue;
                $neighbours[] = "{$px},{$py}";
            }
        }
        return $neighbours;
    }

    public function fromProcessed(): static
    {
        return (new ForkLift)
            ->fromRows($this->processed);
    }

    public function recursivelyCount(): int
    {
        $count = $this->countRollsThatCanBeRemoved();
        if ($count === 0) {
            return 0;
        }
        return $count + $this->recursivelyCount();
    }
}
