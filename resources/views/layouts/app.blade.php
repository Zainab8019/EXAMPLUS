<!doctype html>
@php($rtl = app()->getLocale() === 'ar')
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ExamPlus')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ $rtl ? '.rtl' : '' }}.min.css" rel="stylesheet">
    <style>body{background:#f5f7fb}.navbar-brand{font-weight:700}.card{border:0;box-shadow:0 1px 4px rgba(0,0,0,.08)}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">ExamPlus</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('Tableau de bord') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">{{ __('Utilisateurs') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.groupes.index') }}">{{ __('Groupes') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.modules.index') }}">{{ __('Modules') }}</a></li>
                    @elseif(auth()->user()->isTeacher())
                        <li class="nav-item"><a class="nav-link" href="{{ route('teacher.dashboard') }}">{{ __('Mes examens') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('teacher.questions.index') }}">{{ __('Banque de questions') }}</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.exams.index') }}">{{ __('Mes examens') }}</a></li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2 text-white">
                @foreach(['fr' => 'FR', 'en' => 'EN', 'ar' => 'عربي'] as $code => $label)
                    <a class="btn btn-sm {{ app()->getLocale() === $code ? 'btn-light' : 'btn-outline-light' }}" href="{{ route('lang', $code) }}">{{ $label }}</a>
                @endforeach
                @auth
                    <span class="mx-2">{{ auth()->user()->name }}</span>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-danger">{{ __('Déconnexion') }}</button></form>
                @endauth
            </div>
        </div>
    </div>
</nav>
<main class="container pb-5">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
@include('partials.contact')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
