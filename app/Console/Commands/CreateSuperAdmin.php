<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateSuperAdmin extends Command
{
    protected $signature = 'beyondborders:create-admin
                            {--name= : Full name of the Super Admin}
                            {--email= : Email address of the Super Admin}
                            {--password= : Strong password (min 12 chars, mixed case, number, symbol)}';

    protected $description = 'Create or securely update a Beyond Borders Super Admin account from CLI';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Admin full name');
        $email = $this->option('email') ?: $this->ask('Admin email address');
        $password = $this->option('password') ?: $this->secret('Strong password (min 12 chars, upper/lower/number/symbol)');

        if (!$this->option('password')) {
            $confirm = $this->secret('Confirm password');
            if ($password !== $confirm) {
                $this->error('Passwords do not match.');
                return self::FAILURE;
            }
        }

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'max:100', Password::min(12)->mixedCase()->numbers()->symbols()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        $admin = Admin::where('email', $email)->first() ?? new Admin();
        $isNew = !$admin->exists;
        $admin->email = $email;
        $admin->name = $name;
        $admin->status = 'enable';
        $admin->admin_type = 'super_admin';
        $admin->password = Hash::make($password);
        $admin->save();

        $this->info($isNew
            ? "Super Admin created successfully for {$email}."
            : "Super Admin password & profile updated securely for {$email}.");

        return self::SUCCESS;
    }
}
