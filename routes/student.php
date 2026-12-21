<?php

use App\Http\Controllers\Student\ExamController;
use Illuminate\Support\Facades\Route;

// Routes de l'étudiant : /student/...  (réservées au rôle "student")
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/', [ExamController::class, 'index'])->name('exams.index');
    Route::post('exams/{exam}/start', [ExamController::class, 'start'])->name('exams.start');

    Route::get('attempts/{attempt}', [ExamController::class, 'show'])->name('attempts.show');          // page de passation
    Route::post('attempts/{attempt}/answer', [ExamController::class, 'saveAnswer'])->name('attempts.answer');   // sauvegarde auto (AJAX)
    Route::post('attempts/{attempt}/incident', [ExamController::class, 'incident'])->name('attempts.incident'); // triche (AJAX)
    Route::post('attempts/{attempt}/submit', [ExamController::class, 'submit'])->name('attempts.submit');
    Route::get('attempts/{attempt}/result', [ExamController::class, 'result'])->name('attempts.result');
});
