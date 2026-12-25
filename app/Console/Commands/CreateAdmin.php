<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * php artisan app:create-admin: asks for a name, an email and a password, and creates an account for the panel.
 * أمر يسأل عن الاسم والبريد وكلمة السر، ثم ينشئ حسابًا للوحة التحكم
 */
class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Create a user who can sign in to the admin panel';

    public function handle(): int
    {
        $name = text('Name', required: true);
        $email = text('Email', required: true, validate: ['email' => ['email', 'unique:users,email']]);
        $password = password('Password', required: true, validate: ['password' => Password::defaults()], hint: 'At least 8 characters');

        $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
        // is_admin is not fillable, so no form on the site can ever set it.
        // خانة المدير لا تقبل التعبئة من أي نموذج، فلا يستطيع أحد أن يجعل نفسه مديرًا
        $user->forceFill(['is_admin' => true])->save();

        $this->components->info("Admin {$email} created. Sign in at ".url('/admin'));

        return self::SUCCESS;
    }
}
