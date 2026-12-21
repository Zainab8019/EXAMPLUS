@extends('layouts.app')
@section('content')
<h3 class="mb-3">{{ __('Mes examens') }}</h3>
<div class="row g-3">
@forelse($exams as $e)
@php($a = $attempts->get($e->id))
<div class="col-md-6"><div class="card p-3 h-100">
 <h5>{{ $e->title }}</h5>
 <div class="text-muted small mb-2">{{ $e->module->name }} · {{ $e->duration_minutes }} min<br>{{ $e->starts_at->format('d/m/Y H:i') }} → {{ $e->ends_at->format('d/m/Y H:i') }}</div>
 @if($a)
   <div class="mb-2">@include('partials.status', ['status' => $a->status])</div>
   @if($a->isInProgress() && now()->lt($a->deadline_at))
     <a class="btn btn-warning" href="{{ route('student.attempts.show', $a) }}">{{ __('Reprendre l\'examen') }}</a>
   @else
     <a class="btn btn-outline-primary" href="{{ route('student.attempts.result', $a) }}">{{ __('Voir mon résultat') }}</a>
   @endif
 @elseif($e->isOpen())
   <form method="post" action="{{ route('student.exams.start', $e) }}" onsubmit="return confirm('{{ __('Le chronomètre démarre dès maintenant. Continuer ?') }}')">@csrf<button class="btn btn-success">{{ __('Commencer') }}</button></form>
 @elseif(now()->lt($e->starts_at))<span class="badge text-bg-secondary">{{ __('Pas encore ouvert') }}</span>
 @else<span class="badge text-bg-dark">{{ __('Terminé') }}</span>@endif
</div></div>
@empty<p class="text-muted">{{ __('Aucun examen disponible.') }}</p>@endforelse
</div>
@endsection
