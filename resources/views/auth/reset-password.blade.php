
@extends('layouts.app')

@section('title', 'Réinitialiser le mot de passe')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card p-4">
            <h3 class="mb-3">Nouveau mot de passe</h3>

            <p class="text-muted">
                Choisissez un nouveau mot de passe pour votre compte ExamPlus.
            </p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label class="form-label">Adresse e-mail</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        class="form-control"
                        required
                    >
                    @error('email')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nouveau mot de passe</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                        minlength="8"
                    >
                    @error('password')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirmer le mot de passe</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        required
                        minlength="8"
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Réinitialiser mon mot de passe
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}">Retour à la connexion</a>
            </div>
        </div>
    </div>
</div>
@endsection
