<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Field Service</title>
    <style>
        body {
            background: linear-gradient(135deg,#1e3a5f 0%,#2563eb 100%);
            min-height: 100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }
        .card {
            width: min(100%, 460px);
            background: #fff;
            border-radius: 22px;
            padding: 40px;
            box-shadow: 0 24px 60px rgba(0,0,0,.2);
        }
        .card h1 {
            margin: 0 0 10px;
            font-size: 28px;
            color: #1e3a5f;
        }
        .card p {
            margin: 0 0 24px;
            color: #475569;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display:block;
            margin-bottom:8px;
            font-weight:600;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width:100%;
            padding:12px 14px;
            border:1px solid #cbd5e1;
            border-radius:12px;
            font-size:15px;
            box-sizing:border-box;
        }
        input:focus {
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 0 .2rem rgba(37,99,235,.25);
        }
        .button {
            width:100%;
            padding:14px 16px;
            border:none;
            border-radius:12px;
            background:#2563eb;
            color:#fff;
            font-size:16px;
            cursor:pointer;
        }
        .alert {
            padding:14px 16px;
            border-radius:12px;
            margin-bottom:20px;
        }
        .alert-success { background:#d1fae5; color:#065f46; }
        .alert-error { background:#fee2e2; color:#991b1b; }
        .link-row {
            margin-top:18px;
            font-size:14px;
            color:#475569;
        }
        .link-row a { color:#2563eb; text-decoration:none; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Créer un compte administrateur</h1>
        <p>Inscrivez-vous pour accéder à l’administration Field Service.</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label for="name">Nom complet</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
            <button type="submit" class="button">S’inscrire</button>
        </form>

        <div class="link-row">
            Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
        </div>
    </div>
</body>
</html>
