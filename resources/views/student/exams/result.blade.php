@extends('layouts.app')
@section('content')
<div class="card p-4 text-center mx-auto" style="max-width:520px">
<h4>{{ $attempt->exam->title }}</h4><p class="text-muted">{{ $attempt->exam->module->name }}</p>
@include('partials.status', ['status' => $attempt->status])
<div class="my-4">
@if(in_array($attempt->status, ['fraud_suspected', 'fraud_confirmed']))
  <div class="alert alert-danger">{{ __('Votre examen a été interrompu : comportement suspect détecté. L\'enseignant examinera votre cas.') }}</div>
@elseif($attempt->exam->results_published && $attempt->status === 'graded')
  <div class="display-4 fw-bold text-primary">{{ $attempt->score }} <small class="fs-4 text-muted">/ {{ $attempt->max_score }}</small></div>
@else
  <p class="mb-0">{{ __('Votre examen a bien été soumis. La note sera visible dès sa publication par l\'enseignant.') }}</p>
@endif
</div>
<a class="btn btn-primary" href="{{ route('student.exams.index') }}">{{ __('Retour à mes examens') }}</a>
</div>
@endsection
