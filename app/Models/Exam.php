<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = ['module_id', 'groupe_id', 'teacher_id', 'title', 'description', 'starts_at', 'ends_at',
        'duration_minutes', 'is_published', 'results_published'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_published' => 'boolean',
            'results_published' => 'boolean',
        ];
    }

    public function module() { return $this->belongsTo(Module::class); }
    public function groupe() { return $this->belongsTo(Groupe::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function questions() { return $this->belongsToMany(Question::class)->withPivot('points'); }
    public function attempts() { return $this->hasMany(Attempt::class); }

    /** L'examen est-il ouvert maintenant ? (accès limité à la date et à l'heure) */
    public function isOpen(): bool
    {
        return $this->is_published && now()->between($this->starts_at, $this->ends_at);
    }

    public function totalPoints(): float
    {
        return (float) $this->questions->sum('pivot.points');
    }
}
