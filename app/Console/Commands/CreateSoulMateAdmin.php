<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Console\Question\Question;

class CreateSoulMateAdmin extends Command
{
    protected $signature = 'soul-mate:create-admin';

    protected $description = 'Create the first Soul Mate administrator on this installation';

    public function handle(): int
    {
        if (User::where('is_admin', true)->exists()) {
            $this->error('An administrator already exists. This command does not change existing accounts.');

            return self::FAILURE;
        }

        if (! $this->input->isInteractive()) {
            $this->error('Run this command directly in a terminal to enter a password privately.');

            return self::FAILURE;
        }

        $email = strtolower(trim((string) $this->ask('Administrator email')));
        if (Validator::make(['email' => $email], ['email' => ['required', 'email', 'max:254', 'unique:users,email']])->fails()) {
            $this->error('Enter a valid email that is not already in use.');

            return self::FAILURE;
        }

        $password = $this->readPassword('New password (12 or more characters)');
        if ($password === null || mb_strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")) {
            $this->error('Use at least 12 characters and at most 72 UTF-8 bytes.');

            return self::FAILURE;
        }

        $confirmation = $this->readPassword('Confirm password');
        if ($confirmation === null || ! hash_equals($password, $confirmation)) {
            $this->error('Passwords do not match. No account was created.');

            return self::FAILURE;
        }

        User::create([
            'name' => 'Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'is_admin' => true,
        ]);

        $this->info('Administrator created. Sign in at /soul-admin.');

        return self::SUCCESS;
    }

    private function readPassword(string $label): ?string
    {
        $question = new Question($label);
        $question->setHidden(true)->setHiddenFallback(false);

        return $this->output->askQuestion($question);
    }
}
