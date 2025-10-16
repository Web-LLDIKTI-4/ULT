<?php
use Illuminate\Support\Facades\Schedule;

// Backup database otomatis setiap minggu pada hari Senin jam 2 pagi
// Schedule::command('database:backup')->weeklyOn(1, '00:00');
Schedule::command('database:backup')->everyMinute();
