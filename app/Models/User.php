<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * An account for the admin panel.
 * حساب للدخول إلى لوحة التحكم
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = ['is_admin' => false];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // Nobody can read the password back from the database.
            // لا يستطيع أحد قراءة كلمة السر من قاعدة البيانات
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    /**
     * Filament asks this before it opens the panel.
     * تُسأل هذه الدالة قبل فتح لوحة التحكم، ولا يدخل إلا المدير
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_admin;
    }
}
