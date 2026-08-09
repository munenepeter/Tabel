<?php

namespace App\Console\Commands;

use Tabel\Core\Command;
use Tabel\Core\Router;

class RouteCacheCommand extends Command {

    public function handle(): int {
        try {
            Router::load(APP_ROOT . '/routes/web.php');
            Router::cache();

            $this->info('Routes cached successfully!');
            return 0;
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return 1;
        }
    }
}