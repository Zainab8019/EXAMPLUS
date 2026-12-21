<?php

use App\Http\Controllers\Teacher\CorrectionController;
use App\Http\Controllers\Teacher\ExamController;
use App\Http\Controllers\Teacher\QuestionController;
use Illuminate\Support\Facades\Route;

// Routes de l'enseignant : /teacher/...  (réservées au rôle "teacher")
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Teacher\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('questions', QuestionController::class)->except('show');
    Route::resource('exams', ExamController::class)->except('show');
    Route::post('exams/{exam}/publish', [ExamController::class, 'togglePublish'])->name('exams.publish');
    Route::post('exams/{exam}/publish-results', [ExamController::class, 'toggleResults'])->name('exams.publish-results');

    // Résultats et correction
    Route::get('exams/{exam}/results', [CorrectionController::class, 'results'])->name('exams.results');
    Route::get('attempts/{attempt}', [CorrectionController::class, 'show'])->name('attempts.show');
    Route::post('attempts/{attempt}/grade', [CorrectionController::class, 'grade'])->name('attempts.grade');
    Route::post('attempts/{attempt}/sanction/{decision}', [CorrectionController::class, 'sanction'])->name('attempts.sanction');
});
