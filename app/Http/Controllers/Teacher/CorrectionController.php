<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Exam;
use Illuminate\Http\Request;

/**
 * Résultats d'un examen, correction des questions ouvertes,
 * décision sur les fraudes suspectées.
 */
class CorrectionController extends Controller
{
    // Page des résultats + statistiques d'un examen
    public function results(Exam $exam)
    {
        $this->myExam($exam);

        // Les tentatives dont le temps est écoulé sont soumises ici si l'étudiant est parti
        $exam->attempts()->where('status', 'in_progress')->where('deadline_at', '<=', now())->get()->each->submit();

        $attempts = $exam->attempts()->with('student')->get();
        $corriges = $attempts->whereIn('status', ['graded', 'fraud_confirmed']);
        $total = max($exam->totalPoints(), 0.01);

        $stats = [
            'participants' => $attempts->count(),
            'corriges' => $corriges->count(),
            'moyenne' => $corriges->count() ? round($corriges->avg('score'), 2) : null,
            'min' => $corriges->count() ? (float) $corriges->min('score') : null,
            'max' => $corriges->count() ? (float) $corriges->max('score') : null,
            'reussite' => $corriges->count()
                ? round($corriges->filter(fn ($a) => $a->score >= $total / 2)->count() / $corriges->count() * 100)
                : null, // réussite = au moins la moitié des points
        ];

        return view('teacher.exams.results', compact('exam', 'attempts', 'stats'));
    }

    // Détail d'une copie : réponses, correction, journal des incidents
    public function show(Attempt $attempt)
    {
        $this->myExam($attempt->exam);
        $attempt->load(['student', 'exam.questions.choices', 'answers', 'incidents']);

        return view('teacher.grading.show', [
            'attempt' => $attempt,
            'answers' => $attempt->answers->keyBy('question_id'),
        ]);
    }

    // L'enseignant note les questions ouvertes
    public function grade(Request $request, Attempt $attempt)
    {
        $this->myExam($attempt->exam);
        abort_if($attempt->isInProgress(), 422);

        foreach ($attempt->exam->questions->where('type', 'open') as $question) {
            $value = $request->input('points.'.$question->id);
            if ($value === null || $value === '') {
                continue;
            }
            $points = max(0, min((float) $value, (float) $question->pivot->points)); // jamais plus que le barème
            $attempt->answers()->updateOrCreate(['question_id' => $question->id], ['points_awarded' => $points]);
        }
        $attempt->recalculate();

        return back()->with('success', __('Correction enregistrée.'));
    }

    // Décision sur une fraude suspectée : confirm ou cancel
    public function sanction(Attempt $attempt, string $decision)
    {
        $this->myExam($attempt->exam);
        abort_unless(in_array($decision, ['confirm', 'cancel']) && $attempt->status === 'fraud_suspected', 422);

        $attempt->decideSanction($decision);

        return back()->with('success', $decision === 'confirm'
            ? __('Fraude confirmée : note de 0.')
            : __('Sanction annulée, note recalculée.'));
    }

    // Un enseignant ne voit que SES examens
    private function myExam(Exam $exam): void
    {
        abort_unless($exam->teacher_id === auth()->id(), 403);
    }
}
