<?php

namespace App\Console\Commands\Day6;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CephalopodMath extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'day6:cephalopod-math {file} {--rotated}';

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
        $contents = Storage::disk('local')->get($this->argument('file'));
        $math = (new \App\Services\CephalopodMath)->parse($contents);

        $total = $math->total($this->option('rotated'));
        $this->info("Total of each problem => {$total}");
    }
}
