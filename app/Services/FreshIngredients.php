<?php

namespace App\Services;

use App\Range;

class FreshIngredients
{
    public array $ranges = [];
    public array $ingredientIds = [];

    public function parse(string $content): self
    {
        $items = explode(PHP_EOL, $content);
        $processingRanges = true;

        foreach ($items as $item) {
            if ($item === '') {
                $processingRanges = false;
                continue;
            }

            if ($processingRanges) {
                $this->addRange($item);
            } else {
                $this->addIngredientId($item);
            }
        }

        return $this;
    }

    public function addRange(string $range): self
    {
        $this->ranges []= $range;
        return $this;
    }

    protected function addIngredientId(int $id): self
    {
        $this->ingredientIds []= $id;
        return $this;
    }

    public function countFreshIngredients(): int
    {
        return collect($this->ingredientIds)
            ->filter(fn (int $id) => $this->isIngredientFresh($id))
            ->count();
    }

    public function isIngredientFresh(int $ingredientId): bool
    {
        return collect($this->ranges)
            ->some(function (string $range) use ($ingredientId) {
                list($low, $high) = explode('-', $range);
                $low = (int)$low;
                $high = (int)$high;
                return $ingredientId >= $low && $ingredientId <= $high;
            });
    }

    public function simplifyRanges(?array $initialRanges = null): array
    {
        $aggregatedRanges = [];
        $ranges = $initialRanges ?? $this->ranges;
        $anyChanges = false;

        foreach ($ranges as $range) {
            $currentRange = Range::fromString($range);
            $didCombine = false;

            /** @var Range $otherRange */
            foreach ($aggregatedRanges as $index => $otherRange) {
                if ($otherRange->hasOverlapWith($currentRange)) {
                    $aggregatedRanges[$index] = $otherRange->combineWith($currentRange);
                    $didCombine = true;
                    $anyChanges = true;
                    break;
                }
            }
            if (!$didCombine) {
                $aggregatedRanges[] = $currentRange;
            }
        }

        return $anyChanges
            ? $this->simplifyRanges($aggregatedRanges)
            : $aggregatedRanges;
    }

    public function countIngredientIdsConsideredFresh(): int
    {
        return collect($this->simplifyRanges())
            ->map(fn (Range $range) => $range->length())
            ->sum();
    }
}
