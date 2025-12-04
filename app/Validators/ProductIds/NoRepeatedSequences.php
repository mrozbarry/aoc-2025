<?php

namespace App\Validators\ProductIds;

use Illuminate\Support\Str;

class NoRepeatedSequences implements ProductIdValidator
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
        for ($len = 1; $len <= ($length / 2); $len++) {
            $count= $length / $len;
            if (!is_int($count)) {
                continue;
            }
            $chunk = substr($id, 0, $len);
            $matcher = Str::repeat($chunk, $count);
            if ($matcher === $id) {
                return false;
            }
        }
        return true;
    }
}
