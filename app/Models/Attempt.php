<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Une tentative = un étudiant qui passe un examen.
 * C'est ICI qu'on met la logique de correction (soumission, note, fraude).
 *
 * Statuts possibles :
 *   in_progress     -> l'étudiant est en train de composer
 *   submitted       -> terminé, en attente de correction manuelle
 *   graded          -> corrigé, note finale calculée
 *   fraud_suspected -> 3 avertissements : note 0, l'enseignant doit décider
 *   fraud_confirmed -> l'enseignant a confirmé la fraude (0 définitif)
 */
class Attempt extends Model
{
      protected $fillable = ['exam_id', 'user_id', 'started_at', 'deadline_at', 'submitted_at',
        'status', 'score', 'max_score', 'warnings'];

    protected $attributes = ['status' => 'in_progress'];

    // Transforme ces colonnes en objets date (Carbon) automatiquement
    protected $attributes = ['status' => 'in_progress'];

    protected function casts(): array
    {
        return ['started_at' => 'datetime', 'deadline_at' => 'datetime', 'submitted_at' => 'datetime'];
    }

    // ----- Relations -----
    public function exam() { return $this->belongsTo(Exam::class); }
    public function student() { return $this->belongsTo(User::class, 'user_id'); }
    public function answers() { return $this->hasMany(Answer::class); }
    public function incidents() { return $this->hasMany(Incident::class); }

    // ----- Petites aides -----
    public function isInProgress(): bool { return $this->status === 'in_progress'; }

    // Le temps est-il écoulé ? (la référence est la base de données, pas le navigateur)
    public function isExpired(): bool { return now()->gte($this->deadline_at); }

    // Secondes restantes, calculées par le SERVEUR
    public function secondsLeft(): int
    {
        return max(0, (int) now()->diffInSeconds($this->deadline_at, false));
    }

    // Écrit une ligne dans le journal (table incidents)
    public function log(string $type): void
    {
        $this->incidents()->create(['type' => $type]);
    }

    // ----- Soumission et correction -----

    /** Termine la tentative (bouton, fin du chrono...) puis corrige automatiquement. */
    public function submit(): void
    {
        if (! $this->isInProgress()) {
            return; // déjà terminée
        }
        $this->update([
            'status' => 'submitted',
            'submitted_at' => min(now(), $this->deadline_at),
        ]);
        $this->log('submitted');
        $this->autoGrade();
    }

    /** Corrige les QCM / vrai-faux. Les questions ouvertes attendent l'enseignant. */
    public function autoGrade(): void
    {
        $exam = $this->exam()->with('questions.choices')->first();
        $answers = $this->answers()->get()->keyBy('question_id');
        $max = 0;

        foreach ($exam->questions as $question) {
            $points = (float) $question->pivot->points; // barème de cette question dans cet examen
            $max += $points;
            $answer = $answers->get($question->id);

            if ($question->type === 'open') {
                // Question ouverte restée vide : 0. Sinon l'enseignant corrigera.
                if (! $answer || trim((string) $answer->text_answer) === '') {
                    $this->setPoints($question->id, 0);
                }
                continue;
            }

            // QCM / vrai-faux : points SEULEMENT si les choix cochés = exactement les bonnes réponses
            $chosen = collect($answer?->choice_ids ?? [])->map(fn ($id) => (int) $id)->sort()->values()->all();
            $correct = $question->choices->where('is_correct', true)->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();
            $this->setPoints($question->id, ($chosen !== [] && $chosen === $correct) ? $points : 0);
        }

        $this->update(['max_score' => $max]);
        $this->recalculate();
    }

    /** Additionne les points. Statut "graded" quand TOUTES les questions sont notées. */
    public function recalculate(): void
    {
        if (in_array($this->status, ['fraud_suspected', 'fraud_confirmed'])) {
            return; // en cas de fraude la note reste 0
        }
        $exam = $this->exam()->with('questions')->first();
        $answers = $this->answers()->get()->keyBy('question_id');

        $score = 0;
        $allGraded = true;
        foreach ($exam->questions as $question) {
            $answer = $answers->get($question->id);
            if (! $answer || $answer->points_awarded === null) {
                $allGraded = false;
            } else {
                $score += (float) $answer->points_awarded;
            }
        }
        $this->update(['score' => $score, 'status' => $allGraded ? 'graded' : 'submitted']);
    }

    // ----- Fraude -----

    /** 3e avertissement : on arrête l'examen, note 0, l'enseignant décidera. */
    public function suspectFraud(): void
    {
        $this->update([
            'status' => 'fraud_suspected',
            'score' => 0,
            'submitted_at' => min(now(), $this->deadline_at),
        ]);
        $this->log('fraud_suspected');
    }

    /** Décision de l'enseignant : "confirm" (0 définitif) ou "cancel" (on recalcule la vraie note). */
    public function decideSanction(string $decision): void
    {
        if ($decision === 'confirm') {
            $this->update(['status' => 'fraud_confirmed', 'score' => 0]);
        } else {
            $this->update(['status' => 'submitted']);
            $this->autoGrade();
        }
    }

    // Enregistre les points d'une question (crée ou met à jour la ligne de réponse)
    private function setPoints(int $questionId, float|int $points): void
    {
        Answer::updateOrCreate(
            ['attempt_id' => $this->id, 'question_id' => $questionId],
            ['points_awarded' => $points]
        );
    }
}
