@extends('layouts.teacher')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>{{ $exam->title }} — {{ __('Résultats') }}</h3>
<form method="post" action="{{ route('teacher.exams.publish-results', $exam) }}">@csrf<button class="btn btn-{{ $exam->results_published ? 'outline-secondary' : 'success' }}">{{ $exam->results_published ? __('Masquer les notes') : __('Publier les notes') }}</button></form></div>
<div class="row g-3 mb-4">
@foreach([__('Participants') => $stats['participants'], __('Corrigés') => $stats['corriges'], __('Moyenne') => $stats['moyenne'], __('Min') => $stats['min'], __('Max') => $stats['max'], __('Réussite') => is_null($stats['reussite']) ? null : $stats['reussite'].'%'] as $l => $v)
 <div class="col-6 col-md-2"><div class="card p-3 text-center"><div class="fs-4 fw-bold text-primary">{{ $v ?? '—' }}</div><div class="text-muted small">{{ $l }}</div></div></div>
@endforeach</div>
<div class="card"><table class="table table-hover align-middle mb-0"><thead><tr><th>{{ __('Étudiant') }}</th><th>{{ __('Statut') }}</th><th>{{ __('Note') }}</th><th>{{ __('Avert.') }}</th><th></th></tr></thead><tbody>
@forelse($attempts as $a)<tr><td>{{ $a->student->name }}</td><td>@include('partials.status', ['status' => $a->status])</td><td>{{ $a->score ?? '—' }} / {{ $a->max_score }}</td><td>{{ $a->warnings }}</td>
<td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.attempts.show', $a) }}">{{ __('Ouvrir') }}</a></td></tr>
@empty<tr><td colspan="5" class="text-muted">{{ __('Aucune tentative.') }}</td></tr>@endforelse
</tbody></table></div>
@endsection
