<?php

namespace Tests\DataTransferObjects;

use App\DataTransferObjects\ProductId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProductIdTest extends TestCase
{


    #[Test]
    #[DataProvider('providesProductIds')]
    public function itValidatesAProductId(string|int $id, bool $expectedValidation): void
    {
        $productId = new ProductId($id);

        $this->assertEquals($expectedValidation, $productId->validate());
    }

    public static function providesProductIds(): array
    {
        return [
            'good single digit' => [1, true],
            'bad single digit' => [0, false],
            'good double digit' => [10, true],
            'bad repeated double digit' => [11, false],
            'bad double digit with leading zero' => ['01', false],
        ];
    }
}
