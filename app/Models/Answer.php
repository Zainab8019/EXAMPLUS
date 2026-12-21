<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = ['attempt_id', 'question_id', 'choice_ids', 'text_answer', 'points_awarded'];

    protected function casts(): array
    {
        return ['choice_ids' => 'array'];
    }

    public function question() { return $this->belongsTo(Question::class); }
}
