<?php

namespace App\Console\Commands\Day1;

use App\Services\PasswordDial;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DialTurner extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'day1:dial-turner {--all-hits} {file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run the dial turner for day 1';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $contents = Storage::disk('local')->get($this->argument('file'));
        $instructions = explode("\n", $contents);

        $password = app()->make(PasswordDial::class)
            ->reset()
            ->recordAllHits($this->option('all-hits'))
            ->run($instructions)
            ->countHits(0);

        $this->output->success("Password: $password");

        return self::SUCCESS;
    }
}
