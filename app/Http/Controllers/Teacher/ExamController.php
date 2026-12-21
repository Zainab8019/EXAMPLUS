<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Exam, Groupe, Question};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Création, planification, barème et publication des examens. Responsable : Membre 2 */
class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with(['module', 'groupe'])->withCount('attempts')
            ->where('teacher_id', auth()->id())->latest('starts_at')->get();

        return view('teacher.exams.index', compact('exams'));
    }

    public function create()
    {
        return view('teacher.exams.form', $this->formData(new Exam(['duration_minutes' => 60])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $exam = Exam::create($data['exam'] + ['teacher_id' => auth()->id()]);
        $exam->questions()->sync($data['questions']);

        return redirect()->route('teacher.dashboard')->with('success', __('Examen créé.'));
    }

    public function edit(Exam $exam)
    {
        $this->authorizeOwner($exam);

        return view('teacher.exams.form', $this->formData($exam->load('questions')));
    }

    public function update(Request $request, Exam $exam)
    {
        $this->authorizeOwner($exam);
        abort_if($exam->attempts()->exists(), 403, __('Des étudiants ont déjà commencé cet examen.'));
        $data = $this->validated($request);
        $exam->update($data['exam']);
        $exam->questions()->sync($data['questions']);

        return redirect()->route('teacher.dashboard')->with('success', __('Examen modifié.'));
    }

    public function destroy(Exam $exam)
    {
        $this->authorizeOwner($exam);
        $exam->delete();

        return back()->with('success', __('Examen supprimé.'));
    }

    public function togglePublish(Exam $exam)
    {
        $this->authorizeOwner($exam);
        abort_if(! $exam->is_published && $exam->questions()->count() === 0, 422, __('Ajoutez des questions avant de publier.'));
        $exam->update(['is_published' => ! $exam->is_published]);

        return back()->with('success', $exam->is_published ? __('Examen publié.') : __('Examen dépublié.'));
    }

    public function toggleResults(Exam $exam)
    {
        $this->authorizeOwner($exam);
        $exam->update(['results_published' => ! $exam->results_published]);

        return back()->with('success', $exam->results_published ? __('Notes publiées.') : __('Notes masquées.'));
    }

    private function authorizeOwner(Exam $exam): void
    {
        abort_unless($exam->teacher_id === auth()->id(), 403);
    }

    private function formData(Exam $exam): array
    {
        return [
            'exam' => $exam,
            'modules' => auth()->user()->modules,
            'groupes' => Groupe::orderBy('name')->get(),
            'questions' => Question::with('module')->where('teacher_id', auth()->id())->orderBy('module_id')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'max:200'],
            'description' => ['nullable', 'string'],
            'module_id' => ['required', Rule::in(auth()->user()->modules()->pluck('modules.id')->all())],
            'groupe_id' => ['required', 'exists:groupes,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'selected' => ['required', 'array', 'min:1'],
            'selected.*' => [Rule::exists('questions', 'id')->where('teacher_id', auth()->id())],
            'points' => ['array'],
        ]);

        $questions = [];
        foreach ($data['selected'] as $id) {
            $questions[$id] = ['points' => (float) ($data['points'][$id] ?? 1)]; // barème
        }

        return [
            'exam' => collect($data)->only('title', 'description', 'module_id', 'groupe_id', 'starts_at', 'ends_at', 'duration_minutes')->all(),
            'questions' => $questions,
        ];
    }
}
