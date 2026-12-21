@extends('layouts.app')

@section('content')

<h3>{{ __('Modifier le groupe') }}</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <p class="mb-0">{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST"
      action="{{ route('admin.groupes.update', $groupe) }}"
      class="card p-4">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">{{ __('Nom du groupe') }}</label>
        <input type="text" name="name"
               class="form-control"
               value="{{ old('name', $groupe->name) }}"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">{{ __('Filière') }}</label>
        <input type="text" name="filiere"
               class="form-control"
               value="{{ old('filiere', $groupe->filiere) }}">
    </div>

    <button class="btn btn-primary">{{ __('Enregistrer') }}</button>

    <a href="{{ route('admin.groupes.index') }}"
       class="btn btn-link">{{ __('Annuler') }}</a>
</form>

@endsection