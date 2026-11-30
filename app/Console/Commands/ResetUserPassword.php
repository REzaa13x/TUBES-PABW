<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResetUserPassword extends Command
{
    protected $signature = 'user:reset-password {email} {password}';
    protected $description = 'Reset password for a user (bypasses model casts, writes correct bcrypt hash)';

    public function handle(): int
    {
        $email = $this->argument('email');
        $password = $this->argument('password');

        $user = DB::table('users')->where('email', $email)->first();

        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return 1;
        }

        // Use DB::table to bypass Eloquent model casts (avoids double hashing)
        DB::table('users')
            ->where('email', $email)
            ->update(['password' => Hash::make($password)]);

        $this->info("Password for '{$email}' has been reset successfully.");
        $this->info("You can now login with the new password.");

        return 0;
    }
}
