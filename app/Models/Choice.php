<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Choice extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'question_id',
        'text',
        'is_correct',
        'text_translations',
    ];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'text_translations' => 'array',
        ];
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function translatedText(?string $lang = null): string
    {
        $lang = $lang ?? app()->getLocale();

        return $this->text_translations[$lang]
            ?? $this->text_translations['fr']
            ?? $this->text;
    }
}
