<?php

namespace App\Console\Commands;

use Tabel\Core\Command;

class SeedCommand extends Command {

    public function handle(): int {
        $this->warn('Seeding is not implemented yet. Please use implement your own seeding logic here.');
        return 0;
    }
}
