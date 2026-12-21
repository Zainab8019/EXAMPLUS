<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'module_id',
        'teacher_id',
        'type',
        'text',
        'points',
        'source_key',
        'topic',
        'difficulty',
        'text_translations',
        'explanation_translations',
        'model_answer_translations',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'float',
            'text_translations' => 'array',
            'explanation_translations' => 'array',
            'model_answer_translations' => 'array',
        ];
    }

    // Si le texte est modifié, l'ancienne traduction n'est plus valable
    protected static function booted(): void
    {
        static::updating(function (Question $q) {
            if ($q->isDirty('text') && ! $q->isDirty('text_translations')) {
                $q->text_translations = null;
            }
        });
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function choices()
    {
        return $this->hasMany(Choice::class);
    }

    public function exams()
    {
        return $this->belongsToMany(Exam::class)->withPivot('points');
    }

    public function translatedText(?string $lang = null): string
    {
        $lang = $lang ?? app()->getLocale();

        return $this->text_translations[$lang]
            ?? $this->text_translations['fr']
            ?? $this->text;
    }
}
