<?php

use Illuminate\Support\Facades\Schedule;

// Add one cron entry on the server:  * * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1
Schedule::command('bank:process')->hourly()->withoutOverlapping();
