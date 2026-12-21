<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['code', 'name'];

    public function teachers() { return $this->belongsToMany(User::class); }
    public function questions() { return $this->hasMany(Question::class); }
    public function exams() { return $this->hasMany(Exam::class); }
}
