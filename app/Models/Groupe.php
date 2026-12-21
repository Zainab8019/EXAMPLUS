<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    protected $fillable = [
        'name',
        'filiere',
    ];

    public function students()
    {
        return $this->hasMany(User::class, 'groupe_id')
                    ->where('role', 'student');
    }
}