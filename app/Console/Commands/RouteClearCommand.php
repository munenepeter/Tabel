<?php

namespace App\Console\Commands;

use Tabel\Core\Command;
use Tabel\Core\Router;

class RouteClearCommand extends Command {

    public function handle(): int {
        try {
            $cleared = Router::clearCache();

            $this->info($cleared ? 'Route cache cleared!' : 'No route cache found.');
            return 0;
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return 1;
        }
    }
}
