<?php

namespace App\DataTransferObjects;

use App\Services\ProductIds;
use App\Validators\ProductIds\ProductIdValidator;
use Illuminate\Support\Facades\Pipeline;

readonly class ProductId
{
    public function __construct(public string $id)
    {
    }

    public function validate(string $group = 'part1'): bool
    {
        foreach (ProductIds::VALIDATORS[$group] as $validatorClass) {
            /** @type ProductIdValidator $validator */
            $validator = app()->make($validatorClass);
            if (!$validator->validate($this->id)) {
                return false;
            }
        }

        return true;
    }

    public function __toString(): string
    {
        return $this->id;
    }

}
