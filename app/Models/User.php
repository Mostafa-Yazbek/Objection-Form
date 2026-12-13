<?php
namespace App\Models;
use App\Enums\UserRole;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'role' => UserRole::class, 'is_active' => 'boolean'];
    }
    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SUPER_ADMIN;
    }
    public function isViewer(): bool
    {
        return $this->role === UserRole::VIEWER;
    }
    public function isDataEntry(): bool
    {
        return $this->role === UserRole::DATA_ENTRY;
    }
    public function complaintForms(): HasMany
    {
        return $this->hasMany(ComplaintForm::class, 'created_by');
    }
}
