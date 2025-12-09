<?php

namespace App\Console\Commands\Day3;

use App\Services\BatteryBankJoltage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class HighestJoltage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'day3:highest-joltage {file} {count=2}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $batterBankJoltage = new BatteryBankJoltage();
        $joltage = collect(explode(PHP_EOL, Storage::disk('local')->get($this->argument('file'))))
            ->map(fn ($bank) => $batterBankJoltage->largestJoltage($bank, $this->argument('count')))
            ->sum();

        $this->line("Highest joltage sum: {$joltage}");

        return self::SUCCESS;
    }
}
