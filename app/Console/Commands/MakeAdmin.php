<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'jixpay:admin {email}';

    protected $description = 'Create a new administrator using a hidden password prompt';

    public function handle(): int
    {
        $email = $this->argument('email');
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || User::where('email', $email)->exists()) {
            $this->error('Supply a valid unused email address.');

            return self::FAILURE;
        }
        $password = $this->secret('New password (at least 16 characters)');
        if (strlen((string) $password) < 16 || $password !== $this->secret('Repeat password')) {
            return self::FAILURE;
        }
        $user = new User(['name' => 'Administrator', 'email' => $email, 'password' => $password]);
        $user->admin = true;
        $user->save();

        return self::SUCCESS;
    }
}
