<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

// Notifikasi hanya bisa didengar oleh pemiliknya
Broadcast::channel('user.{id}', fn (User $user, $id) => (string) $user->id === $id);
