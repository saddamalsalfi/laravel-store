<?php

namespace App\Core\Console\Commands;

use Illuminate\Console\Command;

class ProjectVersion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'alashab:version';

    /**
     * The console command aliases.
     *
     * @var array
     */
    protected $aliases = ['project:version', 'bagisto:version'];

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Displays current version of Alashab Shop installed';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->comment('v'.core()->version());
    }
}