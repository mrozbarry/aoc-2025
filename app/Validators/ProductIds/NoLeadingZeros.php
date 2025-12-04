<?php

namespace App\Validators\ProductIds;

use Illuminate\Support\Str;

class NoLeadingZeros implements ProductIdValidator
{

    public function validate(string $id): bool
    {
        return !Str::startsWith($id, '0');
    }
}
