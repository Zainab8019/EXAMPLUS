
@extends('layouts.app')

@section('content')

<h3 class="mb-3">{{ __('Groupes') }}</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.groupes.store') }}"
      class="card p-3 mb-3 row g-2 flex-row">
    @csrf

    <div class="col-md-4">
        <input name="name" class="form-control"
               placeholder="{{ __('Nom du groupe') }} (GI-2A)" required>
    </div>

    <div class="col-md-5">
        <input name="filiere" class="form-control"
               placeholder="{{ __('Filière') }}">
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary w-100">
            {{ __('Ajouter') }}
        </button>
    </div>
</form>

<div class="card">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>{{ __('Groupe') }}</th>
                <th>{{ __('Filière') }}</th>
                <th>{{ __('Étudiants') }}</th>
                <th>{{ __('Actions') }}</th>
            </tr>
        </thead>

        <tbody>
            @foreach($groupes as $g)
                <tr>
                    <td>{{ $g->name }}</td>
                    <td>{{ $g->filiere }}</td>
                    <td>{{ $g->students_count }}</td>

                    <td class="text-end">
                        <a href="{{ route('admin.groupes.edit', $g) }}"
                           class="btn btn-sm btn-outline-primary">
                            {{ __('Modifier') }}
                        </a>

                        <form method="POST"
                              action="{{ route('admin.groupes.destroy', $g) }}"
                              class="d-inline"
                              onsubmit="return confirm('Supprimer ce groupe ?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-outline-danger">
                                {{ __('Supprimer') }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
