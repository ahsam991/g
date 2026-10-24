<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('documents:check-expiry')->dailyAt('09:00');
Schedule::command('appointments:send-reminders')->hourly();
Schedule::command('backup:run')->dailyAt('02:00');

// Hostinger has no Supervisor, so the one-minute cron drains the database queue (emails, notifications).
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')->everyMinute()->withoutOverlapping();
