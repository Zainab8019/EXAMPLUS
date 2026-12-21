<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Exam;
use Illuminate\Http\Request;

/**
 * Tout le côté ÉTUDIANT dans un seul contrôleur :
 * liste des examens -> démarrer -> passer l'examen -> soumettre -> résultat.
 */
class ExamController extends Controller
{
    const MAX_AVERTISSEMENTS = 3; // au 3e avertissement : élimination

    // 1) Liste des examens publiés du groupe de l'étudiant
    public function index()
    {
        $user = auth()->user();
        $exams = Exam::with('module')
            ->where('groupe_id', $user->groupe_id) // uniquement SA classe
            ->where('is_published', true)          // uniquement les examens publiés
            ->orderByDesc('starts_at')->get();
        $attempts = $user->attempts()->get()->keyBy('exam_id');

        return view('student.exams.index', compact('exams', 'attempts'));
    }

    // 2) Clic sur "Commencer" : on crée la tentative
    public function start(Exam $exam)
    {
        $user = auth()->user();
        abort_unless($exam->groupe_id === $user->groupe_id && $exam->is_published, 403);

        // Une seule tentative autorisée par examen
        $existing = Attempt::where('exam_id', $exam->id)->where('user_id', $user->id)->first();
        if ($existing) {
            return redirect()->route('student.attempts.show', $existing);
        }

        // L'examen doit être ouvert (entre la date de début et la date de fin)
        abort_unless($exam->isOpen(), 403, __('Cet examen n\'est pas ouvert actuellement.'));

        $attempt = Attempt::create([
            'exam_id' => $exam->id,
            'user_id' => $user->id,
            'started_at' => now(),
            // Heure limite = maintenant + durée, sans dépasser la fermeture de l'examen
            'deadline_at' => min(now()->addMinutes($exam->duration_minutes), $exam->ends_at),
            'max_score' => $exam->totalPoints(),
        ]);
        $attempt->log('started');

        return redirect()->route('student.attempts.show', $attempt);
    }

    // 3) La page de l'examen
    public function show(Attempt $attempt)
    {
        $this->mine($attempt);

        // Temps écoulé ou déjà terminé ? -> on soumet et on affiche le résultat
        if (! $attempt->isInProgress() || $attempt->isExpired()) {
            $attempt->submit();
            return redirect()->route('student.attempts.result', $attempt);
        }

        // IMPORTANT : on ne charge PAS la colonne is_correct => les bonnes réponses
        // n'arrivent jamais dans le navigateur de l'étudiant.
        $questions = $attempt->exam->questions()->with('choices:id,question_id,text')->get();

        // Mélange : ordre "aléatoire" mais identique si l'étudiant rafraîchit la page
        $questions = $questions->sortBy(fn ($q) => crc32($attempt->id.'-'.$q->id))->values();
        foreach ($questions as $q) {
            $q->setRelation('choices', $q->choices->sortBy(fn ($c) => crc32($attempt->id.'-'.$c->id))->values());
        }

        return view('student.exams.take', [
            'attempt' => $attempt,
            'exam' => $attempt->exam,
            'questions' => $questions,
            'saved' => $attempt->answers()->get()->keyBy('question_id'), // réponses déjà enregistrées
            'remaining' => $attempt->secondsLeft(),                     // secondes restantes (serveur)
            'maxWarnings' => self::MAX_AVERTISSEMENTS,
        ]);
    }

    // 4) Sauvegarde automatique d'une réponse (appelée en AJAX à chaque changement)
    public function saveAnswer(Request $request, Attempt $attempt)
    {
        $this->mine($attempt);

        if (! $attempt->isInProgress() || $attempt->isExpired()) {
            $attempt->submit();
            return response()->json(['redirect' => route('student.attempts.result', $attempt)]);
        }

        $request->validate(['question_id' => 'required|integer', 'choice_ids' => 'nullable|array', 'text_answer' => 'nullable|string|max:10000']);
        $question = $attempt->exam->questions()->with('choices')->findOrFail($request->question_id);

        if ($question->type === 'open') {
            $data = ['choice_ids' => null, 'text_answer' => $request->text_answer];
        } else {
            // On garde seulement les choix qui appartiennent vraiment à cette question
            $valid = array_intersect(array_map('intval', $request->input('choice_ids', [])), $question->choices->pluck('id')->all());
            $data = ['choice_ids' => array_values($valid), 'text_answer' => null];
        }
        $attempt->answers()->updateOrCreate(['question_id' => $question->id], $data);

        return response()->json(['saved' => true]);
    }

    // 5) Détection de triche : le JavaScript prévient le serveur
    public function incident(Request $request, Attempt $attempt)
    {
        $this->mine($attempt);
        $type = $request->validate(['type' => 'required|in:tab_switch,blur,fullscreen_exit,copy_paste'])['type'];

        if (! $attempt->isInProgress()) {
            return response()->json(['ignored' => true]);
        }

        $attempt->log($type); // journal visible par l'enseignant et l'admin

        // Le copier-coller est seulement noté. Les autres événements = 1 avertissement.
        if ($type !== 'copy_paste') {
            $attempt->increment('warnings');
        }
        $attempt->refresh();

        // 3e avertissement : élimination (note 0, fraude suspectée)
        if ($attempt->warnings >= self::MAX_AVERTISSEMENTS) {
            $attempt->suspectFraud();
            return response()->json(['eliminated' => true, 'redirect' => route('student.attempts.result', $attempt)]);
        }

        return response()->json(['warnings' => $attempt->warnings, 'max' => self::MAX_AVERTISSEMENTS]);
    }

    // 6) Bouton "Terminer et soumettre"
    public function submit(Attempt $attempt)
    {
        $this->mine($attempt);
        $attempt->submit();

        return redirect()->route('student.attempts.result', $attempt);
    }

    // 7) Page résultat
    public function result(Attempt $attempt)
    {
        $this->mine($attempt); // un étudiant ne voit que SES résultats
        if ($attempt->isInProgress() && $attempt->isExpired()) {
            $attempt->submit(); // temps écoulé : soumission automatique
        }
        $attempt->load('exam.module');

        return view('student.exams.result', compact('attempt'));
    }

    // Sécurité : une tentative appartient à un seul étudiant
    private function mine(Attempt $attempt): void
    {
        abort_unless($attempt->user_id === auth()->id(), 403);
    }
}
