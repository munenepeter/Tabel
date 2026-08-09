<?php

use App\Console\Commands\SampleCommand;
use App\Console\Commands\RouteCacheCommand;
use App\Console\Commands\RouteClearCommand;

return [
    //route commands, clear and cache
    'route:cache' => RouteCacheCommand::class,
    'route:clear' => RouteClearCommand::class,

    // Sample command for demonstration
    'sample:command' => SampleCommand::class,
];