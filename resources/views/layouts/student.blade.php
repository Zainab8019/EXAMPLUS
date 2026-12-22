<!doctype html>
@php($rtl = app()->getLocale() === 'ar')
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ExamPlus - Espace étudiant')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ $rtl ? '.rtl' : '' }}.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #741b35;
            --primary-dark: #561126;
            --background: #f7f7f9;
            --text: #292733;
            --muted: #85838e;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .student-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: var(--primary);
            color: white;
            padding: 28px 18px;
            z-index: 1000;
        }

        html[dir="rtl"] .student-sidebar {
            left: auto;
            right: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 38px;
            font-size: 23px;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .brand-icon {
            background: white;
            color: var(--primary);
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .sidebar-label {
            color: #e5cbd3;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 13px;
            margin-bottom: 12px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #f1dfe5;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(255,255,255,.16);
            color: white;
        }

        .sidebar-link i {
            width: 20px;
        }

        .sidebar-bottom {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        .student-main {
            margin-left: 250px;
            min-height: 100vh;
        }

        html[dir="rtl"] .student-main {
            margin-left: 0;
            margin-right: 250px;
        }

        .student-header {
            height: 76px;
            background: white;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 35px;
            gap: 20px;
        }

        .language-link {
            color: #777;
            text-decoration: none;
            font-size: 13px;
            padding: 6px 9px;
            border-radius: 6px;
        }

        .language-link.active {
            background: #f5e9ed;
            color: var(--primary);
            font-weight: bold;
        }

        .student-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 1px solid #eee;
            padding-left: 20px;
        }

        html[dir="rtl"] .student-profile {
            border-left: 0;
            border-right: 1px solid #eee;
            padding-left: 0;
            padding-right: 20px;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #f1e1e7;
            color: var(--primary);
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .student-content {
            padding: 35px;
        }

        .logout-button {
            border: 0;
            background: transparent;
            color: #f4dce4;
            padding: 12px 14px;
            width: 100%;
            text-align: left;
            font-size: 14px;
        }

        .logout-button:hover {
            color: white;
        }

        @media (max-width: 768px) {
            .student-sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                padding: 0 7px 35px;
            }

            .brand-name,
            .sidebar-label,
            .sidebar-link span,
            .logout-text {
                display: none;
            }

            .sidebar-link {
                justify-content: center;
                padding: 14px 5px;
            }

            .sidebar-bottom {
                left: 8px;
                right: 8px;
            }

            .student-main {
                margin-left: 70px;
            }

            html[dir="rtl"] .student-main {
                margin-left: 0;
                margin-right: 70px;
            }

            .student-header {
                padding: 0 12px;
                gap: 8px;
            }

            .student-content {
                padding: 20px 14px;
            }
        }

        /* ===== Style ExamPlus, comme l'espace enseignant ===== */
        :root { --primary: #7a1843; --primary-dark: #551033; --background: #f6f3f4; }

        body { font-family: Inter, Arial, sans-serif; }

        .student-sidebar { background: linear-gradient(#741a40, #551033); overflow-y: auto; }
        .brand-icon { background: #ffffff18; color: #fff; border: 1px solid #ffffff30; }

        .sidebar-link { padding: 13px 16px; border-radius: 12px; font-weight: 500; }
        .sidebar-link:hover { background: #ffffff18; color: #fff; }
        .sidebar-link.active { background: #fff; color: var(--primary); }

        .student-header { background: #fffdfb; border-bottom: 1px solid #ece6e8; }
        .language-link { font-weight: 600; }
        .language-link.active { background: #f1e1e8; }
        .profile-avatar { width: 42px; height: 42px; background: #d99a8f; color: #2b2430; }

        .card { border: 1px solid #e9e4e8; border-radius: 16px; background: #fffdfb; }

        @media (min-width: 769px) {
            .student-sidebar { width: 260px; }
            .student-main { margin-left: 260px; }
            html[dir="rtl"] .student-main { margin-left: 0; margin-right: 260px; }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="student-sidebar">

        <a href="{{ route('student.exams.index') }}" class="brand">
            <span class="brand-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </span>
            <span class="brand-name">ExamPlus</span>
        </a>

        <div class="sidebar-label">Menu étudiant</div>

        <nav>
            <a href="{{ route('student.exams.index') }}#overview" class="sidebar-link active">
                <i class="fa-solid fa-house"></i>
                <span>Vue d'ensemble</span>
            </a>

            <a href="{{ route('student.exams.index') }}#exams" class="sidebar-link">
                <i class="fa-solid fa-file-pen"></i>
                <span>Mes examens</span>
            </a>

            <a href="{{ route('student.exams.index') }}#results" class="sidebar-link">
                <i class="fa-solid fa-chart-column"></i>
                <span>Mes résultats</span>
            </a>

            <!-- BESOIN D'AIDE : AFFICHER L'EMAIL ADMIN -->
            <a href="#"
               class="sidebar-link"
               onclick="afficherEmailAdmin(); return false;">
                <i class="fa-solid fa-circle-question"></i>
                <span>Besoin d'aide</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            @include('partials.profile')
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>
                    <span class="logout-text">Déconnexion</span>
                </button>
            </form>
        </div>

    </aside>

    <div class="student-main">

        <header class="student-header">

            <div class="d-flex align-items-center gap-1">
                @foreach(['fr' => 'FR', 'ar' => 'AR', 'en' => 'EN'] as $code => $label)
                    <a href="{{ route('lang', $code) }}"
                       class="language-link {{ app()->getLocale() === $code ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="student-profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <div class="fw-semibold" style="font-size:13px">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="text-muted" style="font-size:11px">
                        Étudiant
                    </div>
                </div>
            </div>

        </header>

        <main class="student-content">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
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

            @yield('content')

        </main>

    </div>

    <script>
        function afficherEmailAdmin() {
            const emailAdmin = @json(\App\Models\User::where('role', 'admin')->value('email'));

            alert("Email de l'administration : " + emailAdmin);
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('modals')
    @stack('scripts')

</body>
</html>