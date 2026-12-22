<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:create {email} {--name=Admin} {--password=}', function (string $email) {
    $password = $this->option('password') ?: \Illuminate\Support\Str::password(16, symbols: false);

    $user = \App\Models\User::updateOrCreate(
        ['email' => $email],
        ['name' => $this->option('name'), 'password' => \Illuminate\Support\Facades\Hash::make($password)]
    );

    $this->info("Admin tayyor: {$user->email}");
    if (! $this->option('password')) {
        $this->line("Parol: {$password}");
    }
})->purpose('Create or reset the admin panel account');
