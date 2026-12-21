@extends('layouts.app')
@section('content')
<h3 class="mb-3">{{ __('Tableau de bord') }}</h3>
<div class="row g-3 mb-4">
@foreach($stats as $label => $value)
    <div class="col-6 col-md-2"><div class="card p-3 text-center"><div class="fs-2 fw-bold text-primary">{{ $value }}</div><div class="text-muted">{{ $label }}</div></div></div>
@endforeach
</div>
<div class="card p-3 mb-4"><h5>{{ __('Supervision des examens') }}</h5>
<table class="table mb-0"><thead><tr><th>{{ __('Examen') }}</th><th>{{ __('Module') }}</th><th>{{ __('Groupe') }}</th><th>{{ __('Enseignant') }}</th><th>{{ __('Date') }}</th><th>{{ __('Tentatives') }}</th></tr></thead><tbody>
@forelse($exams as $e)<tr><td>{{ $e->title }} @unless($e->is_published)<span class="badge text-bg-secondary">{{ __('Brouillon') }}</span>@endunless</td><td>{{ $e->module->code }}</td><td>{{ $e->groupe->name }}</td><td>{{ $e->teacher->name }}</td><td>{{ $e->starts_at->format('d/m/Y H:i') }}</td><td>{{ $e->attempts_count }}</td></tr>
@empty<tr><td class="text-muted">{{ __('Aucun examen.') }}</td></tr>@endforelse
</tbody></table></div>
<div class="card p-3"><h5>{{ __('Fraudes suspectées récentes') }}</h5>
<table class="table mb-0"><tbody>
@forelse($suspects as $a)<tr><td>{{ $a->student->name }}</td><td>{{ $a->exam->title }}</td><td>{{ $a->updated_at->format('d/m/Y H:i') }}</td></tr>
@empty<tr><td class="text-muted">{{ __('Aucun cas.') }}</td></tr>@endforelse
</tbody></table></div>
@endsection
