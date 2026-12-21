
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mot de passe oublié - ExamPlus</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #ffffff;
            font-family: 'Inter', sans-serif;
            color: #292329;
        }

        .forgot-container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 25px 32px 50px;
        }

        .back-link {
            display: inline-block;
            color: #811a47;
            font-size: 18px;
            font-weight: 700;
            text-decoration: none;
            margin-bottom: 75px;
        }

        .back-link:hover {
            color: #651536;
        }

        h1 {
            font-size: clamp(36px, 5vw, 54px);
            font-weight: 400;
            margin: 0 0 22px;
            letter-spacing: -1.5px;
        }

        .description {
            color: #788493;
            font-size: 20px;
            line-height: 1.7;
            margin-bottom: 50px;
        }

        .form-label {
            display: block;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 28px;
        }

        .input-icon {
            position: absolute;
            left: 23px;
            top: 50%;
            transform: translateY(-50%);
            color: #98a3b2;
            font-size: 22px;
            font-weight: 700;
        }

        .email-input {
            width: 100%;
            height: 72px;
            border: 1px solid #d5d7d9;
            border-radius: 16px;
            padding: 15px 22px 15px 58px;
            font-family: inherit;
            font-size: 17px;
            font-weight: 600;
            outline: none;
            transition: .2s;
        }

        .email-input:focus {
            border-color: #811a47;
            box-shadow: 0 0 0 3px rgba(129,26,71,.08);
        }

        .email-input::placeholder {
            color: #929292;
        }

        .submit-btn {
            width: 100%;
            height: 75px;
            background: #811a47;
            color: white;
            border: none;
            border-radius: 15px;
            font-family: inherit;
            font-size: 19px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            box-shadow: 0 8px 15px rgba(129,26,71,.10);
        }

        .submit-btn:hover {
            background: #651536;
        }

        .security-box {
            display: flex;
            align-items: center;
            gap: 17px;
            margin-top: 38px;
            padding: 20px 23px;
            background: #f5f1ed;
            border-radius: 15px;
            color: #788493;
            font-size: 17px;
            line-height: 1.5;
        }

        .security-icon {
            font-size: 27px;
            color: #788493;
            flex-shrink: 0;
        }

        .alert {
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .alert-danger {
            background: #fcebed;
            color: #a1263d;
        }

        .alert-success {
            background: #eaf6ee;
            color: #267442;
        }

        @media (max-width: 600px) {
            .forgot-container {
                padding: 22px;
            }

            .back-link {
                margin-bottom: 65px;
            }

            h1 {
                font-size: 36px;
            }

            .description {
                font-size: 16px;
                margin-bottom: 40px;
            }

            .security-box {
                font-size: 14px;
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<div class="forgot-container">

    <!-- Retour à la connexion -->
    <a href="{{ route('login') }}" class="back-link">
        ← Retour à la connexion
    </a>

    <!-- Titre -->
    <h1>Mot de passe oublié ?</h1>

    <p class="description">
        Indiquez votre adresse e-mail. Nous vous enverrons un lien de
        réinitialisation sécurisé.
    </p>

    <!-- Messages de résultat -->
    @if(session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Formulaire -->
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <label class="form-label" for="email">
            Adresse e-mail
        </label>

        <div class="input-wrapper">
            <span class="input-icon">@</span>

            <input
                type="email"
                id="email"
                name="email"
                class="email-input"
                value="{{ old('email') }}"
                placeholder="vous@exemple.com"
                required
                autofocus
            >
        </div>

        <button type="submit" class="submit-btn">
            Envoyer le lien
        </button>
    </form>

    <!-- Information de sécurité -->
    <div class="security-box">
        <span class="security-icon">♧</span>

        <span>
            Le lien expirera automatiquement après 60 minutes.
        </span>
    </div>

</div>

</body>
</html>
