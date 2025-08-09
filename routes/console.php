<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('debug:users', function () {
    $this->info('=== DEBUG USERS TABLE ===');
    
    $users = User::all(['id', 'nama_user', 'username', 'foto']);
    
    foreach ($users as $user) {
        $this->line("ID: {$user->id} | Name: {$user->nama_user} | Username: {$user->username} | Foto: " . ($user->foto ?? 'NULL'));
    }
    
})->purpose('Debug users table data');
