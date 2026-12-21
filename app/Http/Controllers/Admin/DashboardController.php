<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Exam;
use App\Models\Groupe;
use App\Models\Module;
use App\Models\User;

class DashboardController extends Controller
{
    // Tableau de bord : chiffres clés + supervision des examens
    public function index()
    {
        $stats = [
            __('Enseignants') => User::where('role', 'teacher')->count(),
            __('Étudiants') => User::where('role', 'student')->count(),
            __('Groupes') => Groupe::count(),
            __('Modules') => Module::count(),
            __('Examens') => Exam::count(),
            __('Tentatives') => Attempt::count(),
        ];

        $exams = Exam::with(['module', 'groupe', 'teacher'])->withCount('attempts')->latest('starts_at')->limit(20)->get();
        $suspects = Attempt::with(['student', 'exam'])->where('status', 'fraud_suspected')->latest()->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'exams', 'suspects'));
    }
}
