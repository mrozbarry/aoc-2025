<?php

namespace App\Validators\ProductIds;

interface ProductIdValidator
{
    public function validate(string $id): bool;
}
