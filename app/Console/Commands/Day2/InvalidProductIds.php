<?php

namespace App\Console\Commands\Day2;

use App\Services\ProductIds;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class InvalidProductIds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'day2:invalid-product-ids {file} {group=part1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $contents = trim(Storage::disk('local')->get($this->argument('file')));

        $productIds = app()->make(ProductIds::class)
            ->validateRanges($contents, $this->argument('group'));

        $sum = collect($productIds->invalid)
            ->map(fn(string $id) => (int)$id)
            ->sum();

        $this->output->success("Sum of invalid numbers: {$sum}");
    }
}
