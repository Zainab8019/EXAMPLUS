```blade
@extends('layouts.app')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="mb-1">{{ __('Banque de questions') }}</h3>
        <p class="text-muted mb-0">
            {{ __('Créez et organisez vos questions par module et par type.') }}
        </p>
    </div>

    <a class="btn btn-primary" href="{{ route('teacher.questions.create') }}">
        + {{ __('Créer une question') }}
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($modules->isEmpty())
    <div class="alert alert-warning">
        {{ __('Aucun module ne vous est affecté. Contactez l’administrateur.') }}
    </div>
@endif

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET"
              action="{{ route('teacher.questions.index') }}"
              class="d-flex flex-wrap gap-2 align-items-center">

            <input type="search"
                   name="search"
                   class="form-control"
                   style="max-width:300px"
                   placeholder="{{ __('Rechercher une question...') }}"
                   value="{{ request('search') }}">

            <select name="module_id" class="form-select" style="max-width:220px">
                <option value="">{{ __('Tous les modules') }}</option>

                @foreach($modules as $m)
                    <option value="{{ $m->id }}"
                        @selected(request('module_id') == $m->id)>
                        {{ $m->code }} - {{ $m->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-outline-primary">
                {{ __('Filtrer') }}
            </button>

            <a href="{{ route('teacher.questions.index') }}"
               class="btn btn-outline-secondary">
                {{ __('Réinitialiser') }}
            </a>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th>{{ __('Question') }}</th>
                    <th>{{ __('Module') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Points') }}</th>
                    <th>{{ __('Utilisée') }}</th>
                    <th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse($questions as $q)
                    <tr>
                        <td style="min-width:220px">
                            <strong>
                                {{ \Illuminate\Support\Str::limit($q->translatedText(), 85) }}
                            </strong>
                        </td>

                        <td>
                            <span class="badge text-bg-light">
                                {{ $q->module->code ?? '-' }}
                            </span>
                        </td>

                        <td>
                            @switch($q->type)
                                @case('qcm')
                                    <span class="badge text-bg-primary">QCM</span>
                                    @break

                                @case('true_false')
                                    <span class="badge text-bg-info">
                                        {{ __('Vrai / Faux') }}
                                    </span>
                                    @break

                                @case('open')
                                    <span class="badge text-bg-warning">
                                        {{ __('Question ouverte') }}
                                    </span>
                                    @break

                                @default
                                    {{ $q->type }}
                            @endswitch
                        </td>

                        <td>{{ $q->points }} pt</td>

                        <td>
                            {{ $q->exams_count }}
                            {{ __('examen(s)') }}
                        </td>

                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary"
                               href="{{ route('teacher.questions.edit', $q) }}">
                                {{ __('Modifier') }}
                            </a>

                            <form class="d-inline"
                                  method="POST"
                                  action="{{ route('teacher.questions.destroy', $q) }}"
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer cette question ?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    {{ __('Supprimer') }}
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            {{ __('Aucune question trouvée.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="card-body border-top d-flex justify-content-center">
        <div class="pagination-small">
            {{ $questions->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<style>
    .pagination-small .pagination {
        margin-bottom: 0;
        font-size: 13px;
    }

    .pagination-small .page-link {
        padding: 5px 10px;
        font-size: 13px;
    }

    .pagination-small svg {
        width: 14px !important;
        height: 14px !important;
    }
</style>

@endsection
