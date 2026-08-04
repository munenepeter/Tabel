<?php

namespace App\Console\Commands;

use Tabel\Core\Command;

class SampleCommand extends Command {

    /**
     * Execute the console command.
     *
     * Run via:  php tabel sample:command
     *
     * @return int  0 = success, 1 = failure
     */
    public function handle(): int {
        try {
            $this->info('Starting sample command...');

            // TODO: add your command logic here

            $this->info('Sample command completed successfully.');
            return 0;
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return 1;
        }
    }
}
