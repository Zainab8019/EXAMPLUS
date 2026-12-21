@extends('layouts.teacher')

@section('content')

@php
    $type = old('type', $question->type);

    $existing = $question->exists
        ? $question->choices->sortBy('id')->values()
        : collect();

    $tf = old(
        'tf_correct',
        $type === 'true_false' && $existing->count()
            ? ($existing->first()->is_correct ? 'true' : 'false')
            : 'true'
    );
@endphp

<div class="mb-4">
    <h3>{{ $question->exists ? __('Modifier la question') : __('Créer une question') }}</h3>
    <p class="text-muted">
        {{ __('Ajoutez une question à votre banque et définissez son barème.') }}
    </p>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>{{ __('Veuillez corriger les erreurs suivantes :') }}</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST"
              action="{{ $question->exists
                  ? route('teacher.questions.update', $question)
                  : route('teacher.questions.store') }}">

            @csrf

            @if($question->exists)
                @method('PUT')
            @endif

            <div class="row g-3">

                <div class="col-md-5">
                    <label class="form-label">{{ __('Module') }}</label>

                    <select name="module_id" class="form-select" required>
                        <option value="">{{ __('Choisir un module') }}</option>

                        @foreach($modules as $m)
                            <option value="{{ $m->id }}"
                                @selected(old('module_id', $question->module_id) == $m->id)>
                                {{ $m->code }} - {{ $m->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">{{ __('Type de question') }}</label>

                    <select name="type" id="type" class="form-select" required>
                        <option value="qcm" @selected($type === 'qcm')>QCM</option>
                        <option value="true_false" @selected($type === 'true_false')>
                            {{ __('Vrai / Faux') }}
                        </option>
                        <option value="open" @selected($type === 'open')>
                            {{ __('Question ouverte') }}
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">{{ __('Points') }}</label>

                    <input type="number"
                           step="0.25"
                           min="0.25"
                           name="points"
                           class="form-control"
                           value="{{ old('points', $question->points ?? 1) }}"
                           required>
                </div>

                <div class="col-12">
                    <label class="form-label">{{ __('Énoncé de la question') }}</label>

                    <textarea name="text"
                              rows="4"
                              class="form-control"
                              placeholder="{{ __('Écrivez votre question ici...') }}"
                              required>{{ old('text', $question->exists ? $question->translatedText() : '') }}</textarea>
                </div>

            </div>

            <hr class="my-4">

            <div id="box-qcm">
                <h5>{{ __('Choix de réponses') }}</h5>

                <p class="text-muted small">
                    {{ __('Ajoutez les propositions et cochez toutes les bonnes réponses.') }}
                </p>

                @for($i = 0; $i < 6; $i++)
                    <div class="input-group mb-2">

                        <div class="input-group-text">
                            <input type="checkbox"
                                   name="choices[{{ $i }}][correct]"
                                   value="1"
                                   class="form-check-input mt-0"
                                   @checked(old(
                                       "choices.$i.correct",
                                       $type === 'qcm' && isset($existing[$i])
                                           ? $existing[$i]->is_correct
                                           : false
                                   ))>
                        </div>

                        <input type="text"
                               name="choices[{{ $i }}][text]"
                               class="form-control"
                               placeholder="{{ __('Choix') }} {{ $i + 1 }}"
                               value="{{ old(
                                   "choices.$i.text",
                                   $type === 'qcm' && isset($existing[$i])
                                       ? $existing[$i]->translatedText()
                                       : ''
                               ) }}">
                    </div>
                @endfor
            </div>

            <div id="box-tf" class="mt-3">
                <h5>{{ __('Bonne réponse') }}</h5>

                <div class="form-check mb-2">
                    <input class="form-check-input"
                           type="radio"
                           name="tf_correct"
                           value="true"
                           id="tft"
                           @checked($tf === 'true')>

                    <label for="tft" class="form-check-label">
                        {{ __('Vrai') }}
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input"
                           type="radio"
                           name="tf_correct"
                           value="false"
                           id="tff"
                           @checked($tf === 'false')>

                    <label for="tff" class="form-check-label">
                        {{ __('Faux') }}
                    </label>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    {{ __('Enregistrer la question') }}
                </button>

                <a href="{{ route('teacher.questions.index') }}"
                   class="btn btn-outline-secondary">
                    {{ __('Annuler') }}
                </a>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('type');
    const qcm = document.getElementById('box-qcm');
    const tf = document.getElementById('box-tf');

    function updateQuestionType() {
        qcm.style.display = select.value === 'qcm' ? 'block' : 'none';
        tf.style.display = select.value === 'true_false' ? 'block' : 'none';
    }

    select.addEventListener('change', updateQuestionType);
    updateQuestionType();
});
</script>
@endpush