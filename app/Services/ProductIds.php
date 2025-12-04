<?php

namespace App\Services;

use App\DataTransferObjects\ProductId;
use App\Validators\ProductIds\NoDoubledSequences;
use App\Validators\ProductIds\NoLeadingZeros;
use App\Validators\ProductIds\NoRepeatedSequences;
use App\Validators\ProductIds\ProductIdValidator;

class ProductIds
{
    const VALIDATORS = [
        'part1' => [
            NoLeadingZeros::class,
            NoDoubledSequences::class,
        ],
        'part2' => [
            NoLeadingZeros::class,
            NoRepeatedSequences::class,
        ]
    ];

    public array $valid = [];
    public array $invalid = [];

    public function validate(string $id, string $group = 'part1'): self
    {
        $productId = new ProductId($id);

        if ($productId->validate($group)) {
            $this->valid[] = $id;

        } else {
            $this->invalid[] = $id;
        }

        return $this;
    }

    public function validateRange(string $range, string $group = 'part1'): self
    {
        list($min, $max) = explode('-', $range);

        foreach (range((int)$min, (int)$max) as $id) {
            $this->validate((string)$id, $group);
        }

        return $this;
    }

    public function validateRanges(string $ranges, string $group = 'part1'): self
    {
        foreach (explode(',', $ranges) as $range) {
            $this->validateRange($range, $group);
        }
        return $this;
    }

}
