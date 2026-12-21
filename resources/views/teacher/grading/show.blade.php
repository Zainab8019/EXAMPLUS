@extends('layouts.teacher')
@section('content')
<a href="{{ route('teacher.exams.results', $attempt->exam) }}">← {{ __('Retour aux résultats') }}</a>
<h3 class="mt-2">{{ $attempt->student->name }} — {{ $attempt->exam->title }}</h3>
<p>@include('partials.status', ['status' => $attempt->status]) &nbsp; {{ __('Note') }} : <strong>{{ $attempt->score ?? '—' }} / {{ $attempt->max_score }}</strong> &nbsp; {{ __('Avertissements') }} : {{ $attempt->warnings }}</p>

@if($attempt->status === 'fraud_suspected')
<div class="alert alert-danger d-flex justify-content-between align-items-center"><span>{{ __('Fraude suspectée : la note est à 0 en attendant votre décision.') }}</span>
<span class="d-flex gap-2">
 <form method="post" action="{{ route('teacher.attempts.sanction', [$attempt, 'confirm']) }}">@csrf<button class="btn btn-danger">{{ __('Confirmer la sanction') }}</button></form>
 <form method="post" action="{{ route('teacher.attempts.sanction', [$attempt, 'cancel']) }}">@csrf<button class="btn btn-outline-dark">{{ __('Annuler la sanction') }}</button></form></span></div>
@endif

<form method="post" action="{{ route('teacher.attempts.grade', $attempt) }}">@csrf
@foreach($attempt->exam->questions as $i => $q)
@php($a = $answers->get($q->id))
<div class="card p-3 mb-3"><div class="d-flex justify-content-between"><strong>{{ $i + 1 }}. {{ $q->translatedText() }}</strong><span class="text-muted">{{ $q->pivot->points }} pts</span></div>
@if($q->type === 'open')
  <div class="bg-light p-2 mt-2 rounded">{{ $a?->text_answer ?: __('(pas de réponse)') }}</div>
  <div class="mt-2 d-flex align-items-center gap-2"><label>{{ __('Points') }} :</label><input type="number" step="0.25" min="0" max="{{ $q->pivot->points }}" name="points[{{ $q->id }}]" class="form-control" style="width:110px" value="{{ $a?->points_awarded }}"></div>
@else
  <ul class="mt-2 mb-1">@foreach($q->choices as $c)
    <li class="{{ $c->is_correct ? 'text-success fw-bold' : '' }}">{{ in_array($c->id, $a?->choice_ids ?? []) ? '☑' : '☐' }} {{ $c->translatedText() }}</li>@endforeach</ul>
  <small class="text-muted">{{ __('Points obtenus') }} : {{ $a?->points_awarded ?? 0 }}</small>
@endif</div>
@endforeach
<button class="btn btn-primary">{{ __('Enregistrer la correction') }}</button></form>

<div class="card p-3 mt-4"><h5>{{ __('Journal des incidents') }}</h5><table class="table table-sm mb-0"><tbody>
@foreach($attempt->incidents as $inc)<tr><td>{{ $inc->created_at->format('d/m/Y H:i:s') }}</td><td>{{ $inc->type }}</td><td>{{ $inc->details }}</td></tr>@endforeach</tbody></table></div>
@endsection
