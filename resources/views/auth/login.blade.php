
<!doctype html>
@php($rtl = app()->getLocale() === 'ar')
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - ExamPlus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ $rtl ? '.rtl' : '' }}.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #fff;
            color: #292329;
        }

        .login-page {
            display: flex;
            min-height: 100vh;
        }

        .left-panel {
            width: 41.6%;
            background: linear-gradient(145deg, #651536, #861b4c);
            color: white;
            padding: 12px 35px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 550px;
            height: 550px;
            border: 90px solid rgba(255,255,255,.035);
            border-radius: 50%;
            bottom: -310px;
            right: -180px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 57px;
            height: 57px;
            border: 1px solid rgba(255,255,255,.25);
            background: rgba(255,255,255,.12);
            border-radius: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 27px;
        }

        .brand-name {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-name span { color: #d68aa8; }

        .quote-content {
            position: relative;
            z-index: 1;
            max-width: 650px;
        }

        .quote-symbol {
            font-size: 95px;
            line-height: .7;
            color: #efa6b9;
            margin-bottom: 75px;
        }

        .quote-content h2 {
            font-size: clamp(25px, 2.3vw, 42px);
            line-height: 1.45;
            font-weight: 700;
            margin-bottom: 45px;
        }

        .left-footer {
            color: #edc5d2;
            position: relative;
            z-index: 1;
        }

        .right-panel {
            width: 58.4%;
            display: flex;
            flex-direction: column;
            padding: 12px 7%;
            position: relative;
        }

        .languages {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        .languages a {
            text-decoration: none;
            color: #687383;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .languages a.active {
            color: #76183e;
            background: #f3e9ee;
        }

        .login-content {
            width: 100%;
            max-width: 660px;
            margin: auto;
            padding: 45px 0;
        }

        .welcome {
            color: #811a47;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        .login-content h1 {
            font-size: clamp(36px, 3vw, 52px);
            font-weight: 400;
            margin-bottom: 22px;
        }

        .subtitle {
            color: #788493;
            font-size: 19px;
            margin-bottom: 55px;
        }

        .form-label {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 13px;
        }

        .form-control {
            height: 72px;
            border: 1px solid #d5d7d9;
            border-radius: 15px;
            padding: 15px 22px;
            font-size: 17px;
            box-shadow: none !important;
        }

        .form-control:focus { border-color: #811a47; }

        .input-wrapper { position: relative; }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 22px;
            transform: translateY(-50%);
            color: #98a3b2;
            font-size: 20px;
            z-index: 2;
        }

        .input-wrapper .form-control { padding-left: 60px; }

        .password-input { padding-right: 75px; }

        .show-password {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: none;
            color: #811a47;
            font-weight: 700;
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 25px 0 38px;
        }

        .login-options a {
            color: #811a47;
            text-decoration: none;
            font-weight: 700;
        }

        .login-btn {
            height: 75px;
            width: 100%;
            background: #811a47;
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 19px;
            font-weight: 700;
            transition: .2s;
        }

        .login-btn:hover {
            background: #651536;
            color: white;
        }

        .demo-box {
            margin-top: 22px;
            padding: 16px;
            border: 1px solid #e4d5dc;
            border-radius: 14px;
            background: #faf5f7;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #811a47;
        }

        .demo-icon {
            width: 48px;
            height: 48px;
            background: #f2e4eb;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .demo-box strong { font-size: 14px; }

        .demo-box small {
            display: block;
            color: #788493;
            margin-top: 5px;
        }

        .contact-text {
            text-align: center;
            color: #788493;
            margin-top: 35px;
        }

        .contact-text a {
            color: #811a47;
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 850px) {
            .left-panel { display: none; }

            .right-panel {
                width: 100%;
                padding: 15px 7%;
            }

            .login-content { max-width: 600px; }
        }

        @media (max-width: 480px) {
            .login-content h1 { font-size: 34px; }

            .subtitle {
                font-size: 15px;
                margin-bottom: 35px;
            }

            .login-options { font-size: 13px; }
        }
    </style>
</head>

<body>

<div class="login-page">

    <!-- PARTIE GAUCHE -->
    <section class="left-panel">

        <div class="brand">
            <div class="brand-icon">▤</div>
            <div class="brand-name">Exam<span>Plus</span></div>
        </div>

        <div class="quote-content">
            <div class="quote-symbol">“</div>

            <h2>
                La réussite commence par une
                évaluation juste, simple et
                accessible à tous.
            </h2>
        </div>

        <div class="left-footer">
            Une plateforme pensée pour la réussite.
        </div>

    </section>

    <!-- PARTIE DROITE -->
    <section class="right-panel">

        <!-- CHANGEMENT DE LANGUE -->
        <div class="languages">
            <span>◎</span>

            @foreach(['fr' => 'FR', 'ar' => 'العربية', 'en' => 'EN'] as $code => $label)
                <a href="{{ route('lang', $code) }}"
                   class="{{ app()->getLocale() === $code ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="login-content">

            <div class="welcome">BIENVENUE</div>

            <h1>Se connecter</h1>

            <p class="subtitle">
                Renseignez vos identifiants pour accéder à votre espace
            </p>

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- FORMULAIRE DE CONNEXION -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Adresse e-mail</label>

                    <div class="input-wrapper">
                        <span class="input-icon">@</span>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control"
                            required
                            autofocus
                            placeholder=" "
                        >
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>

                    <div class="input-wrapper">
                        <span class="input-icon">⬡</span>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control password-input"
                            required
                        >

                        <button
                            type="button"
                            class="show-password"
                            onclick="togglePassword()"
                            id="showPassword"
                        >
                            Voir
                        </button>
                    </div>
                </div>

                <div class="login-options">

                    <span>
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                        >
                        <label for="remember">Se souvenir de moi</label>
                    </span>

                    <!-- MOT DE PASSE OUBLIE -->
                    <a href="{{ route('password.request') }}">
                        Mot de passe oublié ?
                    </a>

                </div>

                <button type="submit" class="login-btn">
                    Se connecter&nbsp; →
                </button>

            </form>

            <!-- CONTACT ADMINISTRATION -->
            <div class="contact-text">
                Un problème de connexion ?

                <a href="#"
                   onclick="alert('Email de l’administration : {{ \App\Models\User::where('role', 'admin')->value('email') }}'); return false;">
                    Contacter l'administration
                </a>
            </div>

        </div>
    </section>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const button = document.getElementById('showPassword');

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'Cacher';
        } else {
            password.type = 'password';
            button.textContent = 'Voir';
        }
    }
</script>

</body>
</html>
