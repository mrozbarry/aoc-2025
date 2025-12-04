<?php

namespace Tests\Services;

use App\Services\ProductIds;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProductIdsTest extends TestCase
{
    private ProductIds $productIdService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->productIdService = new ProductIds();
    }


    #[Test]
    public function itValidatesARange(): void
    {
        $this->productIdService->validateRange('0-11');

        $this->assertEquals([0, 11], $this->productIdService->invalid);
        $this->assertEquals([1, 2, 3, 4, 5, 6, 7, 8, 9, 10], $this->productIdService->valid);
    }


    #[Test]
    public function itValidatesAListOfRanges(): void
    {
        $this->productIdService->validateRanges('11-22,95-115,998-1012,1188511880-1188511890,222220-222224,1698522-1698528,446443-446449,38593856-38593862,565653-565659,824824821-824824827,2121212118-2121212124');

        $this->assertEquals(
            [11, 22, 99, 1010, 1188511885, 222222, 446446, 38593859],
            $this->productIdService->invalid
        );
    }
}
