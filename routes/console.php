<?php

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('webgis:user {username} {email} {--existing : Tetapkan username pada akun yang sudah ada}', function (string $username, string $email): int {
    $username = strtolower(trim($username));
    $email = trim($email);
    $assignExisting = $this->option('existing');

    $validator = validator(compact('username', 'email'), [
        'username' => ['bail', 'required', 'regex:'.User::USERNAME_PATTERN, 'unique:users,username'],
        'email' => ['required', 'email', 'max:255', ...($assignExisting ? [] : ['unique:users,email'])],
    ]);

    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return Command::FAILURE;
    }

    try {
        if ($assignExisting) {
            $updated = User::where('email', $email)
                ->whereNull('username')
                ->update(['username' => $username]);

            if ($updated === 0) {
                $this->error('Akun tidak ditemukan atau sudah memiliki username.');

                return Command::FAILURE;
            }
        } else {
            $name = $this->ask('Nama petugas');
            $password = $this->secret('Kata sandi', false);
            $confirmation = $this->secret('Ulangi kata sandi', false);

            $validator = validator([
                'name' => $name,
                'password' => $password,
                'password_confirmation' => $confirmation,
            ], [
                'name' => ['required', 'string', 'max:255'],
                'password' => ['required', 'string', 'min:12', 'confirmed'],
            ]);

            if ($validator->fails()) {
                $this->error($validator->errors()->first());

                return Command::FAILURE;
            }

            if (strlen($password) > 72 || str_contains($password, "\0")) {
                $this->error('Gunakan kata sandi maksimal 72 byte tanpa karakter NUL.');

                return Command::FAILURE;
            }

            User::create([
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'password' => Hash::make($password),
            ]);
        }
    } catch (UniqueConstraintViolationException) {
        $this->error('Username atau email sudah dipakai.');

        return Command::FAILURE;
    }

    $this->info('Akun petugas siap digunakan.');

    return Command::SUCCESS;
})->purpose('Menyiapkan akun petugas untuk masuk ke WebGIS');
