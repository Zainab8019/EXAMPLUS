<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Attempt, Exam};

class DashboardController extends Controller
{
    public function index()
    {
        $exams = Exam::where('teacher_id', auth()->id());
        $attempts = Attempt::with(['student', 'exam'])
            ->whereHas('exam', fn ($q) => $q->where('teacher_id', auth()->id()))->get();

        // Toutes les notes sont ramenées sur 20
        $sur20 = fn ($list) => $list->count()
            ? round($list->avg(fn ($a) => $a->score / $a->max_score * 20), 1) : null;
        $graded = $attempts->where('status', 'graded')->where('max_score', '>', 0);

        // Les 6 derniers examens qui ont des copies corrigées
        $chart = $graded->groupBy('exam_id')
            ->sortBy(fn ($list) => $list->first()->exam->starts_at)
            ->slice(-6)
            ->map(fn ($list) => ['title' => $list->first()->exam->title, 'average' => $sur20($list)]);

        return view('teacher.dashboard', [
            'upcoming' => $exams->where('is_published', true)
                ->whereBetween('starts_at', [now(), now()->addWeek()])->count(),
            'toGrade' => $attempts->where('status', 'submitted')->count(),
            'frauds' => $attempts->where('status', 'fraud_suspected')->count(),
            'average' => $sur20($graded),
            'chart' => $chart,
            'todo' => $attempts->whereIn('status', ['submitted', 'fraud_suspected'])->sortByDesc('submitted_at'),
        ]);
    }
}
