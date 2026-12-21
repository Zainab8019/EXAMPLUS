
@extends('layouts.student')

@section('title', 'ExamPlus - Espace étudiant')

@section('content')

@php
    $availableExam = $exams->first(fn($exam) => $exam->isOpen());

    $upcomingExams = $exams->filter(
        fn($exam) => now()->lt($exam->starts_at)
    );

    $completedAttempts = $exams->filter(function ($exam) use ($attempts) {
        $attempt = $attempts->get($exam->id);

        return $attempt
            && $exam->results_published
            && in_array($attempt->status, ['graded', 'submitted']);
    });

    $completedCount = $completedAttempts->count();
@endphp

<style>
    .welcome-title {
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .welcome-subtitle {
        color: #85838e;
        font-size: 14px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .exam-featured {
        background: linear-gradient(120deg, #741b35, #922b4b);
        color: white;
        border-radius: 15px;
        padding: 27px;
        position: relative;
        overflow: hidden;
    }

    .exam-featured .exam-label {
        font-size: 12px;
        background: rgba(255,255,255,.17);
        padding: 7px 12px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 17px;
    }

    .exam-featured h3 {
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .exam-featured p {
        color: #f1dce3;
        font-size: 13px;
    }

    .exam-info {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
        margin: 22px 0;
    }

    .exam-info-item {
        font-size: 13px;
        color: #f5e5ea;
    }

    .exam-info-item i {
        margin-right: 7px;
    }

    .btn-exam {
        background: white;
        color: #741b35;
        border: none;
        padding: 11px 19px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
    }

    .btn-exam:hover {
        background: #f4e8ec;
        color: #561126;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 19px;
        height: 100%;
    }

    .dashboard-card h6 {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .dashboard-card .muted {
        color: #85838e;
        font-size: 12px;
    }

    .exam-date {
        color: #741b35;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .empty-state {
        background: white;
        border: 1px dashed #ddd;
        padding: 25px;
        text-align: center;
        border-radius: 12px;
        color: #85838e;
        font-size: 13px;
    }

    .result-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #eee;
    }

    .result-row:last-child {
        border-bottom: 0;
    }

    .btn-result {
        background-color: #741b35;
        color: white;
        border: 1px solid #741b35;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: .2s;
    }

    .btn-result:hover {
        background-color: #561126;
        border-color: #561126;
        color: white;
    }

    /* Carte lorsqu'aucun examen n'est disponible */
    .no-exam-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 38px 25px;
        text-align: center;
    }

    .no-exam-icon {
        width: 75px;
        height: 75px;
        background: #f7edf0;
        color: #741b35;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        font-size: 30px;
    }

    .no-exam-card h5 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 10px;
        color: #292733;
    }

    .no-exam-card p {
        color: #85838e;
        font-size: 13px;
        max-width: 480px;
        margin: 0 auto 22px;
        line-height: 1.7;
    }
</style>

{{-- Bienvenue --}}
<section id="overview" class="mb-4">

    <div class="welcome-title">
        Bonjour, {{ auth()->user()->name }} 👋
    </div>

    <div class="welcome-subtitle">
        Bienvenue dans votre espace étudiant ExamPlus.
        Voici un aperçu de vos examens.
    </div>

    <div class="text-muted mt-2" style="font-size:12px">
        <i class="fa-regular fa-calendar me-1"></i>
        {{ now()->translatedFormat('l d F Y') }}
    </div>

</section>

{{-- Examen disponible --}}
<section class="mb-4" id="exams">

    <h4 class="section-title">Examen disponible</h4>

    @if($availableExam)

        @php($availableAttempt = $attempts->get($availableExam->id))

        <div class="exam-featured">

            <span class="exam-label">
                <i class="fa-solid fa-circle-dot me-1"></i>
                Examen disponible
            </span>

            <h3>{{ $availableExam->title }}</h3>

            <p>
                Module : {{ $availableExam->module->name }}
            </p>

            <div class="exam-info">

                <div class="exam-info-item">
                    <i class="fa-regular fa-clock"></i>
                    {{ $availableExam->duration_minutes }} minutes
                </div>

                <div class="exam-info-item">
                    <i class="fa-regular fa-calendar"></i>
                    {{ $availableExam->starts_at->format('d/m/Y H:i') }}
                </div>

            </div>

            @if($availableAttempt && $availableAttempt->isInProgress()
                && now()->lt($availableAttempt->deadline_at))

                <a href="{{ route('student.attempts.show', $availableAttempt) }}"
                   class="btn btn-exam">
                    Reprendre l'examen
                    <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>

            @elseif($availableAttempt)

                <a href="{{ route('student.attempts.result', $availableAttempt) }}"
                   class="btn btn-exam">
                    Voir mon résultat
                    <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>

            @else

                <form method="POST"
                      action="{{ route('student.exams.start', $availableExam) }}"
                      onsubmit="return confirm('Le chronomètre démarre dès maintenant. Continuer ?')">

                    @csrf

                    <button type="submit" class="btn btn-exam">
                        Commencer l'examen
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </button>

                </form>

            @endif

        </div>

    @else

        <div class="no-exam-card">

            <div class="no-exam-icon">
                <i class="fa-solid fa-calendar-check"></i>
            </div>

            <h5>Aucun examen pour le moment</h5>

            <p>
                Vous n'avez aucun examen à passer actuellement.
                Profitez de ce temps pour réviser vos cours et préparer
                vos prochains examens.
            </p>

            <a href="#upcoming" class="btn-result">
                <i class="fa-solid fa-calendar-days me-2"></i>
                Voir les prochains examens
            </a>

        </div>

    @endif

</section>

{{-- Prochains examens --}}
<section class="mb-4" id="upcoming">

    <h4 class="section-title">Prochains examens</h4>

    <div class="row g-3">

        @forelse($upcomingExams as $exam)

            <div class="col-md-6">

                <div class="dashboard-card">

                    <div class="exam-date">
                        <i class="fa-regular fa-calendar me-1"></i>
                        {{ $exam->starts_at->format('d/m/Y à H:i') }}
                    </div>

                    <h6>{{ $exam->title }}</h6>

                    <div class="muted mb-2">
                        {{ $exam->module->name }}
                    </div>

                    <div class="muted mb-3">
                        <i class="fa-regular fa-clock me-1"></i>
                        Durée : {{ $exam->duration_minutes }} minutes
                    </div>

                    <span class="badge bg-light text-secondary">
                        Pas encore ouvert
                    </span>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="empty-state">
                    <i class="fa-regular fa-calendar-xmark fa-2x mb-3"></i>
                    <p class="mb-0">
                        Aucun examen à venir pour le moment.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

</section>

{{-- Tous les examens --}}
<section class="mb-4">

    <h4 class="section-title">Tous mes examens</h4>

    <div class="row g-3">

        @forelse($exams as $exam)

            @php($attempt = $attempts->get($exam->id))

            <div class="col-md-6">

                <div class="dashboard-card">

                    <h6>{{ $exam->title }}</h6>

                    <div class="muted mb-2">
                        {{ $exam->module->name }}
                    </div>

                    <div class="muted mb-3">
                        {{ $exam->starts_at->format('d/m/Y H:i') }}
                        · {{ $exam->duration_minutes }} min
                    </div>

                    @if($attempt)

                        <div class="mb-3">
                            @include('partials.status', ['status' => $attempt->status])
                        </div>

                        @if($attempt->isInProgress() && now()->lt($attempt->deadline_at))

                            <a href="{{ route('student.attempts.show', $attempt) }}"
                               class="btn btn-sm btn-warning">
                                Reprendre l'examen
                            </a>

                        @elseif($exam->results_published)

                            <a href="{{ route('student.attempts.result', $attempt) }}"
                               class="btn-result">
                                <i class="fa-solid fa-chart-column me-1"></i>
                                Voir mon résultat
                            </a>

                        @else

                            <span class="badge bg-light text-secondary">
                                Résultat non publié
                            </span>

                        @endif

                    @elseif($exam->isOpen())

                        <form method="POST"
                              action="{{ route('student.exams.start', $exam) }}"
                              onsubmit="return confirm('Le chronomètre démarre dès maintenant. Continuer ?')">

                            @csrf

                            <button class="btn btn-sm btn-success">
                                Commencer
                            </button>

                        </form>

                    @elseif(now()->lt($exam->starts_at))

                        <span class="badge bg-light text-secondary">
                            Pas encore ouvert
                        </span>

                    @else

                        <span class="badge bg-secondary">
                            Terminé
                        </span>

                    @endif

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="empty-state">
                    <i class="fa-regular fa-folder-open fa-2x mb-3"></i>
                    <p class="mb-0">
                        Aucun examen disponible.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

</section>

{{-- Résultats --}}
<section id="results" class="mb-4">

    <h4 class="section-title">Mes résultats</h4>

    <div class="dashboard-card">

        @forelse($completedAttempts as $exam)

            @php($attempt = $attempts->get($exam->id))

            <div class="result-row">

                <div>
                    <h6 class="mb-1">{{ $exam->title }}</h6>

                    <div class="muted">
                        {{ $exam->module->name }}
                    </div>
                </div>

                <div class="text-end">

                    @if($attempt->status === 'graded')

                        <div class="fw-bold" style="color:#741b35">
                            {{ $attempt->score }} / {{ $attempt->max_score }}
                        </div>

                    @else

                        <span class="badge bg-warning text-dark">
                            En attente de correction
                        </span>

                    @endif

                    <a href="{{ route('student.attempts.result', $attempt) }}"
                       class="small text-decoration-none">
                        Détails
                    </a>

                </div>

            </div>

        @empty

            <div class="empty-state">
                <i class="fa-solid fa-chart-column fa-2x mb-3"></i>
                <p class="mb-0">
                    Vos résultats publiés apparaîtront ici.
                </p>
            </div>

        @endforelse

    </div>

</section>

@endsection
