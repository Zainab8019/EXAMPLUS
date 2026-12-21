@extends('layouts.teacher')
@section('content')
@php
 $selected = old('selected', $exam->exists ? $exam->questions->pluck('id')->all() : []);
 $pts = $exam->exists ? $exam->questions->pluck('pivot.points', 'id') : collect();
@endphp
<h3>{{ $exam->exists ? __('Modifier l\'examen') : __('Nouvel examen') }}</h3>
<form method="post" class="card p-4" action="{{ $exam->exists ? route('teacher.exams.update', $exam) : route('teacher.exams.store') }}">
@csrf @if($exam->exists) @method('PUT') @endif
<div class="row g-3">
 <div class="col-md-8"><label class="form-label">{{ __('Titre') }}</label><input name="title" class="form-control" value="{{ old('title', $exam->title) }}" required></div>
 <div class="col-md-4"><label class="form-label">{{ __('Durée (minutes)') }}</label><input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $exam->duration_minutes) }}" required></div>
 <div class="col-12"><label class="form-label">{{ __('Consignes') }}</label><textarea name="description" class="form-control" rows="2">{{ old('description', $exam->description) }}</textarea></div>
 <div class="col-md-3"><label class="form-label">{{ __('Module') }}</label><select name="module_id" class="form-select">@foreach($modules as $m)<option value="{{ $m->id }}" @selected(old('module_id', $exam->module_id) == $m->id)>{{ $m->code }} - {{ $m->name }}</option>@endforeach</select></div>
 <div class="col-md-3"><label class="form-label">{{ __('Groupe') }}</label><select name="groupe_id" class="form-select">@foreach($groupes as $g)<option value="{{ $g->id }}" @selected(old('groupe_id', $exam->groupe_id) == $g->id)>{{ $g->name }}</option>@endforeach</select></div>
 <div class="col-md-3"><label class="form-label">{{ __('Ouverture') }}</label><input type="datetime-local" name="starts_at" class="form-control" value="{{ old('starts_at', $exam->starts_at?->format('Y-m-d\TH:i')) }}" required></div>
 <div class="col-md-3"><label class="form-label">{{ __('Fermeture') }}</label><input type="datetime-local" name="ends_at" class="form-control" value="{{ old('ends_at', $exam->ends_at?->format('Y-m-d\TH:i')) }}" required></div>
</div>
<h5 class="mt-4">{{ __('Questions et barème') }}</h5>
<table class="table table-sm align-middle"><thead><tr><th></th><th>{{ __('Question') }}</th><th>Type</th><th>{{ __('Module') }}</th><th style="width:110px">{{ __('Points') }}</th></tr></thead><tbody>
@forelse($questions as $q)
<tr><td><input type="checkbox" class="form-check-input" name="selected[]" value="{{ $q->id }}" @checked(in_array($q->id, $selected))></td>
<td>{{ \Illuminate\Support\Str::limit($q->translatedText(), 90) }}</td><td>{{ $q->type }}</td><td>{{ $q->module->code }}</td>
<td><input type="number" step="0.25" min="0.25" name="points[{{ $q->id }}]" class="form-control form-control-sm" value="{{ old("points.$q->id", $pts[$q->id] ?? $q->points) }}"></td></tr>
@empty<tr><td colspan="5" class="text-muted">{{ __('Créez d\'abord des questions dans la banque de questions.') }}</td></tr>@endforelse
</tbody></table>
<div><button class="btn btn-primary">{{ __('Enregistrer') }}</button> <a class="btn btn-link" href="{{ route('teacher.dashboard') }}">{{ __('Annuler') }}</a></div>
</form>
@endsection
