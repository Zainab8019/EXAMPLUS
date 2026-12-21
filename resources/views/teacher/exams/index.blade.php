
@extends('layouts.teacher')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>{{ __('Mes examens') }}</h3>

    <a class="btn btn-primary" href="{{ route('teacher.exams.create') }}">
        + {{ __('Nouvel examen') }}
    </a>
</div>

<div class="card">
    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>{{ __('Examen') }}</th>
                    <th>{{ __('Module') }}</th>
                    <th>{{ __('Groupe') }}</th>
                    <th>{{ __('Fenêtre') }}</th>
                    <th>{{ __('Durée') }}</th>
                    <th>{{ __('Tentatives') }}</th>
                    <th>{{ __('Résultats') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>
            </thead>

            <tbody>

                @forelse($exams as $e)

                    <tr>

                        <td>
                            <strong>{{ $e->title }}</strong>

                            <br>

                            <span class="badge text-bg-{{ $e->is_published ? 'success' : 'secondary' }}">
                                {{ $e->is_published ? __('Publié') : __('Brouillon') }}
                            </span>
                        </td>

                        <td>{{ $e->module->code }}</td>

                        <td>{{ $e->groupe->name }}</td>

                        <td class="small">
                            {{ $e->starts_at->format('d/m H:i') }}
                            →
                            {{ $e->ends_at->format('d/m H:i') }}
                        </td>

                        <td>{{ $e->duration_minutes }} min</td>

                        <td>{{ $e->attempts_count }}</td>

                        <td>
                            @if($e->results_published)

                                <span class="badge text-bg-success">
                                    <i class="fa-solid fa-check"></i>
                                    {{ __('Publiés') }}
                                </span>

                            @else

                                <span class="badge text-bg-warning">
                                    {{ __('Non publiés') }}
                                </span>

                            @endif
                        </td>

                        <td class="text-end text-nowrap">

                            {{-- Publier / dépublier l'examen --}}
                            <form class="d-inline"
                                  method="POST"
                                  action="{{ route('teacher.exams.publish', $e) }}">

                                @csrf

                                <button class="btn btn-sm btn-outline-success">
                                    {{ $e->is_published ? __('Dépublier') : __('Publier') }}
                                </button>

                            </form>

                            {{-- Consulter les résultats --}}
                            <a class="btn btn-sm btn-outline-primary"
                               href="{{ route('teacher.exams.results', $e) }}">
                                {{ __('Résultats') }}
                            </a>

                            {{-- Publier / masquer les notes --}}
                            @if($e->attempts_count > 0)

                                <form class="d-inline"
                                      method="POST"
                                      action="{{ route('teacher.exams.publish-results', $e) }}"
                                      onsubmit="return confirm('{{ $e->results_published ? __('Voulez-vous masquer les notes ?') : __('Voulez-vous publier les notes pour les étudiants ?') }}')">

                                    @csrf

                                    <button class="btn btn-sm {{ $e->results_published ? 'btn-outline-danger' : 'btn-success' }}">

                                        @if($e->results_published)
                                            <i class="fa-solid fa-eye-slash"></i>
                                            {{ __('Masquer les notes') }}
                                        @else
                                            <i class="fa-solid fa-bullhorn"></i>
                                            {{ __('Publier les notes') }}
                                        @endif

                                    </button>

                                </form>

                            @endif

                            {{-- Modifier / supprimer --}}
                            @if($e->attempts_count == 0)

                                <a class="btn btn-sm btn-outline-secondary"
                                   href="{{ route('teacher.exams.edit', $e) }}">
                                    {{ __('Modifier') }}
                                </a>

                                <form class="d-inline"
                                      method="POST"
                                      action="{{ route('teacher.exams.destroy', $e) }}"
                                      onsubmit="return confirm('{{ __('Voulez-vous vraiment supprimer cet examen ?') }}')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger">
                                        ✕
                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            {{ __('Aucun examen.') }}
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection
