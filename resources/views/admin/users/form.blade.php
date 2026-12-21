
@extends('layouts.app')

@section('content')

<h3>{{ $user->exists ? __('Modifier le compte') : __('Nouveau compte') }}</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" class="card p-4"
      action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">

    @csrf
    @if($user->exists)
        @method('PUT')
    @endif

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">{{ __('Nom') }}</label>
            <input name="name" class="form-control"
                   value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Mot de passe') }}</label>
            <input type="password" name="password" class="form-control"
                   {{ $user->exists ? '' : 'required' }}>
            @if($user->exists)
                <small class="text-muted">Laisser vide pour ne pas changer.</small>
            @endif
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Rôle') }}</label>
            <select name="role" id="role" class="form-select" required>
                @foreach(['admin' => 'Admin', 'teacher' => 'Enseignant', 'student' => 'Étudiant'] as $k => $v)
                    <option value="{{ $k }}"
                        @selected(old('role', $user->role) === $k)>
                        {{ $v }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4" id="groupBox">
            <label class="form-label">{{ __('Groupe') }}</label>
            <select name="groupe_id" class="form-select">
                <option value="">—</option>
                @foreach($groupes as $g)
                    <option value="{{ $g->id }}"
                        @selected(old('groupe_id', $user->groupe_id) == $g->id)>
                        {{ $g->name }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-primary">
            {{ __('Enregistrer') }}
        </button>

        <a href="{{ route('admin.users.index') }}" class="btn btn-link">
            {{ __('Annuler') }}
        </a>
    </div>

</form>

@push('scripts')
<script>
    const role = document.getElementById('role');
    const groupBox = document.getElementById('groupBox');

    function toggleGroup() {
        groupBox.style.display = role.value === 'student' ? '' : 'none';
    }

    role.addEventListener('change', toggleGroup);
    toggleGroup();
</script>
@endpush

@endsection
