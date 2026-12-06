<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an administrator account securely';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Administrator setup requires an interactive terminal. Run php artisan admin:create.');

            return self::FAILURE;
        }

        $email = Str::lower(trim((string) $this->ask('Email akun admin')));
        $emailValidator = Validator::make(
            ['email' => $email],
            ['email' => ['required', 'email', 'max:255']],
        );

        if ($emailValidator->fails()) {
            foreach ($emailValidator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $existingUser = User::query()->where('email', $email)->first();

        if ($existingUser !== null) {
            return $this->reportExistingAccount($existingUser);
        }

        $name = trim((string) $this->ask('Nama admin'));
        $password = (string) $this->secret('Password admin (minimal 12 karakter)');
        $passwordConfirmation = (string) $this->secret('Konfirmasi password admin');

        $accountValidator = Validator::make(
            [
                'name' => $name,
                'password' => $password,
                'password_confirmation' => $passwordConfirmation,
            ],
            [
                'name' => ['required', 'string', 'max:255'],
                'password' => ['required', 'string', 'min:12', 'confirmed'],
            ],
        );

        if ($accountValidator->fails()) {
            foreach ($accountValidator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        try {
            User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => User::ROLE_ADMIN_LEGACY,
            ]);
        } catch (UniqueConstraintViolationException $exception) {
            $existingUser = User::query()->where('email', $email)->first();

            if ($existingUser === null) {
                throw $exception;
            }

            return $this->reportExistingAccount($existingUser);
        }

        $this->info('Administrator berhasil dibuat.');

        return self::SUCCESS;
    }

    private function reportExistingAccount(User $user): int
    {
        if ($user->isOwner()) {
            $this->info('Akun owner dengan email tersebut sudah ada dan tidak diubah.');

            return self::SUCCESS;
        }

        $this->error('Email tersebut sudah dimiliki akun dengan role berbeda. Akun tidak diubah.');

        return self::FAILURE;
    }
}
