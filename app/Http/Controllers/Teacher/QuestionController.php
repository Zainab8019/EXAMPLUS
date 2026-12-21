<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $modules = auth()->user()
            ->modules()
            ->orderBy('name')
            ->get();

        $questions = Question::with('module')
            ->withCount(['choices', 'exams'])
            ->where('teacher_id', auth()->id())
            ->when($request->filled('module_id'), function ($query) use ($request) {
                $query->where('module_id', $request->module_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('text', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('teacher.questions.index', compact('questions', 'modules'));
    }

    public function create()
    {
        $question = new Question([
            'type' => 'qcm',
            'points' => 1,
        ]);

        $modules = auth()->user()
            ->modules()
            ->orderBy('name')
            ->get();

        return view('teacher.questions.form', compact('question', 'modules'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $question = Question::create([
            'teacher_id' => auth()->id(),
            'module_id' => $data['module_id'],
            'type' => $data['type'],
            'text' => $data['text'],
            'points' => $data['points'],
        ]);

        $this->syncChoices($question, $data);

        return redirect()
            ->route('teacher.questions.index')
            ->with('success', 'Question créée avec succès.');
    }

    public function edit(Question $question)
    {
        $this->authorizeOwner($question);

        $question->load('choices');

        $modules = auth()->user()
            ->modules()
            ->orderBy('name')
            ->get();

        return view('teacher.questions.form', compact('question', 'modules'));
    }

    public function update(Request $request, Question $question)
    {
        $this->authorizeOwner($question);

        $data = $this->validated($request);

        $question->update([
            'module_id' => $data['module_id'],
            'type' => $data['type'],
            'text' => $data['text'],
            'points' => $data['points'],
        ]);

        $this->syncChoices($question, $data);

        return redirect()
            ->route('teacher.questions.index')
            ->with('success', 'Question modifiée avec succès.');
    }

    public function destroy(Question $question)
    {
        $this->authorizeOwner($question);

        if ($question->exams()->exists()) {
            return back()->with(
                'error',
                'Cette question est utilisée dans un examen. Suppression impossible.'
            );
        }

        $question->choices()->delete();
        $question->delete();

        return redirect()
            ->route('teacher.questions.index')
            ->with('success', 'Question supprimée avec succès.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'module_id' => ['required', 'integer', 'exists:modules,id'],
            'type' => ['required', 'in:qcm,true_false,open'],
            'text' => ['required', 'string', 'min:3'],
            'points' => ['required', 'numeric', 'min:0.25'],

            'choices' => ['nullable', 'array'],
            'choices.*.text' => ['nullable', 'string', 'max:1000'],
            'choices.*.correct' => ['nullable', 'boolean'],

            'tf_correct' => ['required_if:type,true_false', 'in:true,false'],
        ]);

        $assignedModule = auth()->user()
            ->modules()
            ->where('modules.id', $data['module_id'])
            ->exists();

        if (!$assignedModule) {
            throw ValidationException::withMessages([
                'module_id' => 'Ce module ne vous est pas affecté.',
            ]);
        }

        if ($data['type'] === 'qcm') {
            $choices = collect($data['choices'] ?? [])
                ->filter(function ($choice) {
                    return !empty(trim($choice['text'] ?? ''));
                });

            if ($choices->count() < 2) {
                throw ValidationException::withMessages([
                    'choices' => 'Un QCM doit contenir au moins deux choix.',
                ]);
            }

            if (!$choices->contains(function ($choice) {
                return !empty($choice['correct']);
            })) {
                throw ValidationException::withMessages([
                    'choices' => 'Cochez au moins une bonne réponse.',
                ]);
            }

            $data['choices'] = $choices->values()->all();
        }

        return $data;
    }

    private function syncChoices(Question $question, array $data): void
    {
        $question->choices()->delete();

        if ($data['type'] === 'qcm') {
            foreach ($data['choices'] ?? [] as $choice) {
                $question->choices()->create([
                    'text' => trim($choice['text']),
                    'is_correct' => !empty($choice['correct']),
                ]);
            }
        }

        if ($data['type'] === 'true_false') {
            $correctAnswer = $data['tf_correct'];

            foreach (['true', 'false'] as $answer) {
                $question->choices()->create([
                    'text' => $answer === 'true' ? 'Vrai' : 'Faux',
                    'is_correct' => $answer === $correctAnswer,
                ]);
            }
        }
    }

    private function authorizeOwner(Question $question): void
    {
        abort_unless((int) $question->teacher_id === (int) auth()->id(), 403);
    }
}
