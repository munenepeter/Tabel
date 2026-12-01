<?php

use App\Console\Commands\SampleCommand;

/*
|--------------------------------------------------------------------------
| Console commands
|--------------------------------------------------------------------------
| The framework already provides: list, serve, migrate, key:generate,
| route:list, route:cache, route:clear, cache:clear and config:clear.
| Register your own here as 'name' => Class::class. Using the same name as a
| built-in replaces it.
*/
return [
    // Sample command for demonstration
    'sample:command' => SampleCommand::class,
];
