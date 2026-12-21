@extends('layouts.app')
@section('content')
<h3>{{ __('Module') }} {{ $module->code }}</h3>
<form method="post" action="{{ route('admin.modules.update', $module) }}" class="card p-4">@csrf @method('PUT')
 <div class="row g-3"><div class="col-md-3"><label class="form-label">Code</label><input name="code" class="form-control" value="{{ old('code', $module->code) }}"></div>
 <div class="col-md-9"><label class="form-label">{{ __('Intitulé') }}</label><input name="name" class="form-control" value="{{ old('name', $module->name) }}"></div></div>
 <h6 class="mt-4">{{ __('Enseignants affectés') }}</h6>
 @foreach($teachers as $t)<div class="form-check"><input class="form-check-input" type="checkbox" name="teachers[]" value="{{ $t->id }}" id="t{{ $t->id }}" @checked($module->teachers->contains($t->id))><label class="form-check-label" for="t{{ $t->id }}">{{ $t->name }}</label></div>@endforeach
 <div class="mt-3"><button class="btn btn-primary">{{ __('Enregistrer') }}</button> <a class="btn btn-link" href="{{ route('admin.modules.index') }}">{{ __('Annuler') }}</a></div>
</form>
@endsection
