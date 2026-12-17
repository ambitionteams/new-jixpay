<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'jixpay:admin {email} {--name=Administrator}';

    protected $description = 'Create an administrator (or promote an existing user) with a hidden password prompt';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Supply a valid email address.');

            return self::FAILURE;
        }
        $password = (string) $this->secret('Password (at least 12 characters)');
        if (strlen($password) < 12 || $password !== $this->secret('Repeat password')) {
            $this->error('Passwords must match and be at least 12 characters.');

            return self::FAILURE;
        }
        $user = User::firstOrNew(['email' => $email]);
        $user->name = $user->name ?: $this->option('name');
        $user->password = $password;
        $user->is_admin = true;
        // Created from the server shell, so the address is trusted: no emailed code is needed to sign in.
        $user->email_verified_at ??= now();
        $user->save();
        $this->info("Administrator ready: $email — sign in at ".admin_url('login')."");

        return self::SUCCESS;
    }
}
