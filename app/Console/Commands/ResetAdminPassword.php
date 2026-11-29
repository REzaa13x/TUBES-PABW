<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ResetAdminPassword extends Command
{
    protected $signature = 'app:reset-admin-password {email : Email akun admin yang sudah ada}';

    protected $description = 'Reset password akun admin yang sudah ada melalui terminal hosting';

    public function handle(): int
    {
        $email = trim($this->argument('email'));
        $user = User::where('email', $email)->first();

        if (! $user || $user->role !== 'admin') {
            $this->error('Akun admin tidak ditemukan pada database aktif: '.config('database.connections.'.config('database.default').'.database'));
            return self::FAILURE;
        }

        $password = $this->secret('Password baru (minimal 8 karakter)');
        $confirmation = $this->secret('Ulangi password baru');
        $validator = Validator::make([
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], ['password' => 'required|string|min:8|confirmed']);

        if ($validator->fails()) {
            $this->error('Password minimal 8 karakter dan konfirmasi harus sama.');
            return self::FAILURE;
        }

        $user->forceFill([
            'password' => Hash::make($password),
            'remember_token' => Str::random(60),
        ])->save();

        $this->info('Password admin berhasil diperbarui. Silakan login dengan password baru.');
        return self::SUCCESS;
    }
}
