
@extends('layouts.student')

@section('title', 'Mon résultat - ExamPlus')

@section('content')

<style>
    .result-container {
        max-width: 750px;
        margin: 20px auto;
    }

    .result-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 35px;
        text-align: center;
    }

    .result-icon {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: #f5e9ed;
        color: #741b35;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 25px;
    }

    .result-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .result-module {
        color: #85838e;
        font-size: 14px;
    }

    .result-score {
        font-size: 52px;
        font-weight: 700;
        color: #741b35;
        margin: 20px 0;
    }

    .result-score small {
        font-size: 23px;
        color: #85838e;
    }

    .result-message {
        background: #f8f5f6;
        border-radius: 10px;
        padding: 18px;
        color: #666;
        font-size: 14px;
        margin: 20px 0;
    }

    .btn-back {
        display: inline-block;
        background: #741b35;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-back:hover {
        background: #561126;
        color: white;
    }
</style>

<div class="result-container">

    <div class="mb-4">
        <h3 class="fw-bold">Mon résultat</h3>
        <p class="text-muted small">
            Consultez les informations concernant votre examen.
        </p>
    </div>

    <div class="result-card">

        <div class="result-icon">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>

        <h4 class="result-title">
            {{ $attempt->exam->title }}
        </h4>

        <p class="result-module">
            {{ $attempt->exam->module->name }}
        </p>

        <div class="my-3">
            @include('partials.status', ['status' => $attempt->status])
        </div>

        @if(in_array($attempt->status, ['fraud_suspected', 'fraud_confirmed']))

            <div class="alert alert-danger mt-4">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                {{ __('Votre examen a été interrompu : comportement suspect détecté. L\'enseignant examinera votre cas.') }}
            </div>

        @elseif($attempt->exam->results_published && $attempt->status === 'graded')

            <div class="mt-4">
                <div class="text-muted small">Votre note finale</div>

                <div class="result-score">
                    {{ $attempt->score }}
                    <small>/ {{ $attempt->max_score }}</small>
                </div>

                <div class="result-message">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    Votre résultat a été publié. Vous pouvez consulter votre note.
                </div>
            </div>

        @elseif($attempt->status === 'submitted')

            <div class="result-message mt-4">
                <i class="fa-regular fa-clock me-2"></i>
                Votre examen a bien été soumis. Il est en attente de correction par l'enseignant.
            </div>

        @else

            <div class="result-message mt-4">
                <i class="fa-solid fa-lock me-2"></i>
                Votre examen a été corrigé. Votre note sera visible dès sa publication par l'enseignant.
            </div>

        @endif

        <div class="mt-4">
            <a href="{{ route('student.exams.index') }}" class="btn-back">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Retour à mes examens
            </a>
        </div>

    </div>

</div>

@endsection
