<!doctype html>
@php($rtl = app()->getLocale() === 'ar')
@php($admin = auth()->check() && auth()->user()->isAdmin())
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ExamPlus')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ $rtl ? '.rtl' : '' }}.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--p:#7a1843;--soft:#f1e1e8}
        body{background:#f6f3f4;font-family:Inter,Arial,sans-serif;color:#2b2430}
        .side{position:fixed;top:0;bottom:0;inset-inline-start:0;width:260px;overflow-y:auto;padding:28px 18px;display:flex;flex-direction:column;gap:6px;background:linear-gradient(#741a40,#551033);color:#fff}
        .brand{font-size:26px;font-weight:800;margin-bottom:22px}.brand b{color:#b8588a}
        .role{align-self:flex-start;font-size:11px;font-weight:700;border:1px solid #ffffff30;border-radius:6px;padding:7px 11px;margin-bottom:18px}
        .item{display:flex;align-items:center;gap:14px;padding:13px 16px;border-radius:12px;color:#f3dfe7;text-decoration:none;font-weight:500}
        .item:hover{background:#ffffff18;color:#fff}
        .item.active{background:#fff;color:var(--p)}
        .item i{width:20px}
        .help{margin-top:auto;border:1px solid #ffffff25;border-radius:12px;padding:8px}.help a{color:#f3dfe7!important}
        .page.with-side{margin-inline-start:260px}
        .top{display:flex;align-items:center;gap:14px;flex-wrap:wrap;padding:18px 40px;background:#fffdfb;border-bottom:1px solid #ece6e8}
        .top .end{margin-inline-start:auto;display:flex;align-items:center;gap:14px;flex-wrap:wrap}
        .lang{color:#6b6470;text-decoration:none;padding:6px 8px;border-radius:6px;font-weight:600}.lang.active{background:var(--soft);color:var(--p)}
        .avatar{width:42px;height:42px;border-radius:50%;background:#d99a8f;display:grid;place-items:center;font-weight:700}
        main{padding:36px 40px}
        .card{border:1px solid #e9e4e8;border-radius:16px;background:#fffdfb}
        .text-primary{color:var(--p)!important}
        .btn-primary{--bs-btn-bg:var(--p);--bs-btn-border-color:var(--p);--bs-btn-hover-bg:#5c1132;--bs-btn-hover-border-color:#5c1132;--bs-btn-active-bg:#5c1132;--bs-btn-active-border-color:#5c1132}
        @media(max-width:850px){.side{position:static;width:auto}.page.with-side{margin:0}.top,main{padding:18px}}
    </style>
</head>
<body>
@if($admin)
<aside class="side">
    <div class="brand">Exam<b>Plus</b></div>
    <div class="role">ADMIN</div>
    <a class="item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i>{{ __('Tableau de bord') }}</a>
    <a class="item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="fa-solid fa-users"></i>{{ __('Utilisateurs') }}</a>
    <a class="item {{ request()->routeIs('admin.groupes.*') ? 'active' : '' }}" href="{{ route('admin.groupes.index') }}"><i class="fa-solid fa-people-group"></i>{{ __('Groupes') }}</a>
    <a class="item {{ request()->routeIs('admin.modules.*') ? 'active' : '' }}" href="{{ route('admin.modules.index') }}"><i class="fa-solid fa-book"></i>{{ __('Modules') }}</a>
    <div class="help">@include('partials.contact')</div>
    @include('partials.profile')
</aside>
@endif

<div class="page {{ $admin ? 'with-side' : '' }}">
    <header class="top">
        <a class="text-decoration-none fw-bold text-primary" href="{{ route('dashboard') }}">ExamPlus</a>
        <div class="end">
            <div>
                @foreach(['fr' => 'FR', 'ar' => 'العربية', 'en' => 'EN'] as $code => $label)
                    <a class="lang {{ app()->getLocale() === $code ? 'active' : '' }}" href="{{ route('lang', $code) }}">{{ $label }}</a>
                @endforeach
            </div>
            @auth
                <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <strong class="small">{{ auth()->user()->name }}</strong>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-danger">{{ __('Déconnexion') }}</button></form>
            @endauth
        </div>
    </header>
    <main>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
    @unless($admin) @include('partials.contact') @endunless
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('modals')
@stack('scripts')
</body>
</html>