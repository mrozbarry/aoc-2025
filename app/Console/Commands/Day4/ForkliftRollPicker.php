<?php

namespace App\Console\Commands\Day4;

use App\Services\ForkLift;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use function Termwind\parse;

class ForkliftRollPicker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'day4:forklift-roll-picker {file} {--recursive}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $contents = Storage::disk('local')->get($this->argument('file'));

        $forklift = (new ForkLift)->parse($contents);
        $lastCount = $forklift->countRollsThatCanBeRemoved();
        $count = $lastCount;
        while ($this->continueLoop($lastCount)) {
            $forklift = $forklift->fromProcessed();
            $lastCount = $forklift->countRollsThatCanBeRemoved();
            $count += $lastCount;
            $this->output->write('.');
        }
        $this->line('done');

        $this->line("Rolls that can be picked => {$count}");
    }

    protected function continueLoop(int $lastCount): bool
    {
        return $this->option('recursive') && $lastCount > 0;
    }
}
