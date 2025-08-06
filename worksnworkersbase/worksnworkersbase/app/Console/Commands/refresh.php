<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class refresh extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'refresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clears cache, config, route and view';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->info('Clearing Application cache.....');
        $this->call('cache:clear');

        $this->info('Clearing Configuration cache.....');
        $this->call('config:clear');

        $this->info('Clearing Route cache.....');
        $this->call('route:clear');

        $this->info('Clearing Compiled views.....');
        $this->call('view:clear');
    }
}
