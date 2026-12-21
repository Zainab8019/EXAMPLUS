@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>{{ __('Mes examens') }}</h3><a class="btn btn-primary" href="{{ route('teacher.exams.create') }}">+ {{ __('Nouvel examen') }}</a></div>
<div class="card"><table class="table table-hover align-middle mb-0"><thead><tr><th>{{ __('Examen') }}</th><th>{{ __('Module') }}</th><th>{{ __('Groupe') }}</th><th>{{ __('Fenêtre') }}</th><th>{{ __('Durée') }}</th><th>{{ __('Tentatives') }}</th><th></th></tr></thead><tbody>
@forelse($exams as $e)
<tr><td>{{ $e->title }} <span class="badge text-bg-{{ $e->is_published ? 'success' : 'secondary' }}">{{ $e->is_published ? __('Publié') : __('Brouillon') }}</span></td>
<td>{{ $e->module->code }}</td><td>{{ $e->groupe->name }}</td><td class="small">{{ $e->starts_at->format('d/m H:i') }} → {{ $e->ends_at->format('d/m H:i') }}</td><td>{{ $e->duration_minutes }} min</td><td>{{ $e->attempts_count }}</td>
<td class="text-end text-nowrap">
 <form class="d-inline" method="post" action="{{ route('teacher.exams.publish', $e) }}">@csrf<button class="btn btn-sm btn-outline-success">{{ $e->is_published ? __('Dépublier') : __('Publier') }}</button></form>
 <a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.exams.results', $e) }}">{{ __('Résultats') }}</a>
 @if($e->attempts_count == 0)<a class="btn btn-sm btn-outline-secondary" href="{{ route('teacher.exams.edit', $e) }}">{{ __('Modifier') }}</a>
 <form class="d-inline" method="post" action="{{ route('teacher.exams.destroy', $e) }}" onsubmit="return confirm('?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">✕</button></form>@endif
</td></tr>
@empty<tr><td colspan="7" class="text-muted">{{ __('Aucun examen.') }}</td></tr>@endforelse
</tbody></table></div>
@endsection
