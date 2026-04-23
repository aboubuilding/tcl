<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Administration - TRIBUNAL DE COMMERCE DE LOME</title>

    <link rel="stylesheet" href="{{ asset('app/assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('app/assets/plugins/tabler-icons/tabler-icons.min.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root { --primary: #006a4e; --primary-soft: rgba(0, 106, 78, 0.1); --bg-body: #f4f7f6; --radius: 16px; }
        body { background-color: var(--bg-body); font-family: 'Kumbh Sans', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .login-card { background: #ffffff; width: 100%; max-width: 420px; padding: 2.5rem; border-radius: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .brand-area { text-align: center; margin-bottom: 2rem; }
        .brand-area img { height: 60px; margin-bottom: 1rem; }
        .input-group-custom { position: relative; margin-bottom: 1.5rem; }
        .input-group-custom i:not(.toggle-password) { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 1.1rem; }
        .form-control-custom { width: 100%; padding: 12px 15px 12px 45px; border-radius: var(--radius); border: 1.5px solid #e2e8f0; background: #f8fafc; transition: 0.3s; }
        .form-control-custom:focus { outline: none; border-color: var(--primary); background: #fff; box-shadow: 0 0 0 4px var(--primary-soft); }
        .toggle-password { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #64748b; }
        .btn-primary-custom { background-color: var(--primary); color: white; border: none; width: 100%; padding: 14px; border-radius: var(--radius); font-weight: 700; cursor: pointer; transition: 0.2s; }
        .custom-alert { padding: 12px; border-radius: 12px; font-size: 0.85rem; margin-bottom: 1.5rem; background: #fef2f2; color: #991b1b; border: 1px solid #fee2e2; }
        .loader { width: 18px; height: 18px; border: 2px solid #ffffff; border-bottom-color: transparent; border-radius: 50%; display: inline-block; animation: rotation 1s linear infinite; }
        @keyframes rotation { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .d-none { display: none; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-area">
        <img src="{{ asset('app/assets/img/logo_ecommerce.png') }}" alt="Logo">
        <h1 class="h4 fw-bold">TRIBUNAL DE COMMERCE DE LOME</h1>
        <p class="text-muted small">Administration sécurisée</p>
    </div>

    @if($errors->any())
        <div class="custom-alert">
            <i class="ti ti-alert-circle me-2"></i> Identifiants incorrects.
        </div>
    @endif

    <form action="{{ route('admin.login') }}" method="POST" id="loginForm">
        @csrf

        <div class="input-group-custom">
            <input type="email" name="email" class="form-control-custom" placeholder="Adresse email" value="{{ old('email') }}" required autofocus>
            <i class="ti ti-mail"></i>
        </div>

        <div class="input-group-custom">
            <input type="password" name="password" id="password" class="form-control-custom" placeholder="Mot de passe" required>
            <i class="ti ti-lock"></i>
            <i class="ti ti-eye toggle-password"></i>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 small">
            <label class="d-flex align-items-center gap-2" style="cursor:pointer">
                <input type="checkbox" name="remember" style="accent-color: var(--primary)"> Se souvenir
            </label>
            <a href="{{ route('admin.password.request') }}" class="text-decoration-none fw-bold" style="color: var(--primary);">Oublié ?</a>
        </div>

        <button type="submit" class="btn-primary-custom" id="submitBtn">
            <span id="btnText">Se connecter</span>
            <div id="btnLoader" class="loader d-none"></div>
        </button>
    </form>
</div>

<script src="{{ asset('app/assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('pages/login.js') }}"></script>

</body>
</html>