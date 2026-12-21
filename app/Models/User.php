<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'groupe_id', 'locale', 'current_session_id'];

    protected $hidden = ['password', 'remember_token', 'current_session_id'];

    protected function casts(): array
    {
        return ['password' => 'hashed']; // hachage bcrypt automatique
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isTeacher(): bool { return $this->role === 'teacher'; }
    public function isStudent(): bool { return $this->role === 'student'; }

    public function groupe() { return $this->belongsTo(Groupe::class); }
    public function modules() { return $this->belongsToMany(Module::class); }
    public function attempts() { return $this->hasMany(Attempt::class); }
}
