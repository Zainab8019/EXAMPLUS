@extends('layouts.app')
@section('title', __('Connexion'))
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
<div class="card p-4">
    <h3 class="mb-3">{{ __('Connexion') }}</h3>
    <form method="post" action="{{ route('login') }}">@csrf
        <div class="mb-3"><label class="form-label">{{ __('E-mail') }}</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus></div>
        <div class="mb-3"><label class="form-label">{{ __('Mot de passe') }}</label><input type="password" name="password" class="form-control" required></div>
        <button class="btn btn-primary w-100">{{ __('Se connecter') }}</button>
    </form>
</div></div></div>
@endsection
