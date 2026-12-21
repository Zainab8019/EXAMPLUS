@extends('layouts.teacher')

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
        <div class="fw-bold small mb-2" style="color:var(--p)">{{ __('ESPACE ENSEIGNANT') }}</div>
        <h1>{{ __('Bonjour') }}, {{ \Illuminate\Support\Str::before(preg_replace('/^(Pr|Dr)\.?\s+/u', '', auth()->user()->name).' ', ' ') }}</h1>
        <p class="text-muted mb-0">{{ __('Pilotez vos examens et accompagnez vos étudiants.') }}</p>
    </div>
    <a class="btn btn-primary btn-lg" href="{{ route('teacher.questions.create') }}">+ {{ __('Créer une question') }}</a>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['fa-file-lines', __('À venir'), $upcoming, __('Dans les 7 jours'), 'success'],
        ['fa-pen', __('À corriger'), $toGrade, __('Copies en attente'), 'success'],
        ['fa-triangle-exclamation', __('Fraudes suspectées'), $frauds, $frauds ? __('Action requise') : __('Rien à signaler'), $frauds ? 'danger' : 'success'],
        ['fa-chart-column', __('Moyenne globale'), $average ?? '—', __('Sur 20'), 'success'],
    ] as [$icon, $label, $value, $note, $color])
    <div class="col-sm-6 col-xl-3">
        <div class="card p-4 d-flex flex-row align-items-center gap-3 h-100">
            <span class="rounded-3 p-3 fs-4" style="background:var(--soft);color:var(--p)"><i class="fa-solid {{ $icon }}"></i></span>
            <div><div class="text-muted small">{{ $label }}</div><div class="fs-3 fw-bold">{{ $value }}</div><div class="small text-{{ $color }}">{{ $note }}</div></div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <div class="card p-4 h-100">
            <h4>{{ __('Évolution de la moyenne') }}</h4>
            <p class="text-muted">{{ __('Sur les six derniers examens, note sur 20') }}</p>
            <div class="d-flex align-items-end gap-3" style="height:260px">
                @forelse($chart as $bar)
                    <div class="flex-fill text-center h-100 d-flex flex-column justify-content-end" style="min-width:0">
                        <small>{{ $bar['average'] }}</small>
                        <div class="rounded-top" style="height:{{ $bar['average'] * 4 }}%;background:{{ $loop->last ? 'var(--p)' : '#cbd5e1' }}"></div>
                        <small class="text-muted text-truncate" title="{{ $bar['title'] }}">{{ $bar['title'] }}</small>
                    </div>
                @empty
                    <p class="m-auto text-muted">{{ __('Le graphique apparaîtra après la première copie corrigée.') }}</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-xl-5" id="a-traiter">
        <div class="card p-4 h-100">
            <h4>{{ __('À traiter') }}</h4>
            @forelse($todo as $attempt)
                <a class="d-flex align-items-center gap-3 py-3 border-bottom text-decoration-none text-dark" href="{{ route('teacher.attempts.show', $attempt) }}">
                    <span class="rounded-3 p-2 px-3" style="background:#f5ece7;color:var(--p)"><i class="fa-solid {{ $attempt->status === 'submitted' ? 'fa-check' : 'fa-shield-halved' }}"></i></span>
                    <span class="flex-fill">
                        <strong class="d-block">{{ $attempt->status === 'submitted' ? __('Copie à corriger') : __('Fraude suspectée') }}</strong>
                        <small class="text-muted d-block">{{ $attempt->student->name }}, {{ $attempt->exam->title }}</small>
                    </span>
                    <span class="text-muted">{{ app()->getLocale() === 'ar' ? '‹' : '›' }}</span>
                </a>
            @empty
                <p class="text-muted mt-3">{{ __('Aucune copie à traiter pour le moment.') }}</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
