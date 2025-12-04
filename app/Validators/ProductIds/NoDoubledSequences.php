<?php

namespace App\Validators\ProductIds;

class NoDoubledSequences implements ProductIdValidator
{

    public function validate(string $id): bool
    {
        $length = strlen($id);
        if ($length === 0) {
            return false;
        }
        if ($length === 1) {
            return true;
        }
        if ($length % 2 !== 0) {
            return true;
        }
        list($first, $second) = str_split($id, $length / 2);
        return $first !== $second;
    }
}
