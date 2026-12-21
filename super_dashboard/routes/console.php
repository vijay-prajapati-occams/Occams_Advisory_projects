<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Scheduled jobs  (run `php artisan schedule:work` locally, or cron `schedule:run` every minute)
|--------------------------------------------------------------------------
*/

// Nightly compressed PostgreSQL backup, 14 kept. Ship storage/app/backups off-server as well.
Schedule::command('backup:database')->dailyAt('02:15')->onOneServer()->withoutOverlapping();

// Custom domains go live automatically once their DNS verification record appears.
Schedule::command('domains:recheck')->everyFifteenMinutes()->onOneServer()->withoutOverlapping();

// Housekeeping.
Schedule::command('websites:prune-drafts')->dailyAt('03:30')->onOneServer();
Schedule::command('queue:prune-failed --hours=168')->daily();
Schedule::command('queue:prune-batches --hours=72')->daily();

// Horizon metrics (only meaningful while Horizon is running the Redis queues).
Schedule::command('horizon:snapshot')->everyFiveMinutes();
