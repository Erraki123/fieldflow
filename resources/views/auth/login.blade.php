<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Field Service</title>
    <style>
        body {
            background: linear-gradient(135deg,#1e3a5f 0%,#2563eb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }
        .login-card {
            width: min(100%, 420px);
            background: #fff;
            border-radius: 20px;
            padding: 44px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }
        h1 {
            margin: 0 0 12px;
            font-size: 28px;
            color: #1e3a5f;
        }
        p {
            margin: 0 0 28px;
            color: #475569;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-size: 15px;
        }
        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 .2rem rgba(37,99,235,.25);
        }
        .button {
            width: 100%;
            padding: 12px 16px;
            border: none;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Field Service</h1>
        <p>Gestion des interventions terrain</p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input id="password" class="form-control" type="password" name="password" required>
            </div>
            <div class="form-group" style="display:flex; align-items:center; gap:10px;">
                <input id="remember" type="checkbox" name="remember">
                <label for="remember" style="margin:0; font-weight:normal;">Se souvenir de moi</label>
            </div>
            <button type="submit" class="button">Se connecter</button>
        </form>
    </div>
</body>
</html>
