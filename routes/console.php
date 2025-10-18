<?php

use Illuminate\Support\Facades\Schedule;

// Backup database otomatis setiap minggu pada hari Minggu jam 00:30
// Schedule::command('database:backup')->weeklyOn(0, '00:30'); // Minggu jam 00:30
Schedule::command('database:backup')->everyMinute();
