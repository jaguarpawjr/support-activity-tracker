<?php

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Services\SupportActivityCarryForwardService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('support:make-admin {email} {--revoke : Remove administrator access instead}', function (string $email) {
    $user = User::query()->where('email', $email)->first();

    if (! $user) {
        $this->error('No user was found with that email address.');

        return Command::FAILURE;
    }

    $user->forceFill(['is_admin' => ! $this->option('revoke')])->save();
    $this->info($this->option('revoke')
        ? "Administrator access removed for {$user->email}."
        : "Administrator access granted to {$user->email}.");

    return Command::SUCCESS;
})->purpose('Grant or revoke the activity-management administrator role');

Artisan::command('support:create-user', function () {
    $name = $this->ask('Full name');
    $email = $this->ask('Email address');
    $password = $this->secret('Password (minimum 12 characters)');

    $validator = Validator::make([
        'name' => $name,
        'email' => $email,
        'password' => $password,
    ], [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:12'],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return Command::FAILURE;
    }

    $admin = $this->confirm('Should this operator be an administrator?', false);
    $user = User::query()->create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
    ]);
    $user->forceFill(['is_admin' => $admin, 'email_verified_at' => now()])->save();
    $this->info("Operator {$user->email} created successfully.");

    return Command::SUCCESS;
    })->purpose('Securely provision an operator account with a hidden password prompt');
    
    Artisan::command('support:provision-admin', function () {
    $name = getenv('PROVISION_ADMIN_NAME') ?: '';
    $email = getenv('PROVISION_ADMIN_EMAIL') ?: '';
    $password = getenv('PROVISION_ADMIN_PASSWORD') ?: '';

    $validator = Validator::make([
        'name' => $name,
        'email' => $email,
        'password' => $password,
    ], [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'password' => ['required', 'string', 'min:12'],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return Command::FAILURE;
    }

    if (User::query()->where('email', $email)->exists()) {
        $this->error('An account with this email already exists.');

        return Command::FAILURE;
    }

    $user = User::query()->create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
    ]);

    $user->forceFill([
        'is_admin' => true,
        'email_verified_at' => now(),
    ])->save();

    $this->info("Administrator {$user->email} created successfully.");

    return Command::SUCCESS;
    })->purpose('Temporarily provision the first production administrator');

Artisan::command('support:carry-forward {date? : Target calendar date (defaults to today)}', function (SupportActivityCarryForwardService $service) {
    $date = $this->argument('date') ?? today()->toDateString();
    $count = $service->run($date);

    $this->info("Carried forward {$count} pending activities for {$date}.");

    return Command::SUCCESS;
})->purpose('Carry pending support activities forward to a calendar date');
