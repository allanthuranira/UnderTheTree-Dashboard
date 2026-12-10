<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'hub:admin {email} {password} {--name=Administrator}';

    protected $description = 'Create an administrator, or reset the password of an existing one';

    public function handle(): int
    {
        $user = User::updateOrCreate(
            ['email' => $this->argument('email')],
            ['name' => $this->option('name'), 'password' => $this->argument('password')]
        );

        $this->info("Administrator ready: {$user->email}");

        return self::SUCCESS;
    }
}
