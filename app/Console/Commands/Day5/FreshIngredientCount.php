<?php

namespace App\Console\Commands\Day5;

use App\Services\FreshIngredients;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class FreshIngredientCount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'day5:fresh-ingredient-count {file}';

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
        $freshIngredients = (new FreshIngredients)->parse($contents);
        $this->line("Number of fresh ingredients => {$freshIngredients->countFreshIngredients()}");
        $this->line("Number of ids considered fresh => {$freshIngredients->countIngredientIdsConsideredFresh()}");
    }
}
