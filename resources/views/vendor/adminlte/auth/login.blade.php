<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockLite — Entrar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            background: linear-gradient(135deg, #e8f4fd 0%, #f0f9f0 100%);
            font-family: 'Segoe UI', sans-serif;
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(26,110,201,0.13);
            padding: 2.5rem 2rem 2rem;
        }
        .login-card .logo-wrap {
            text-align: center;
            margin-bottom: 1.6rem;
        }
        .login-card .logo-wrap img {
            max-width: 220px;
            width: 80%;
            filter: drop-shadow(0 2px 8px rgba(0,0,0,0.08));
        }
        .login-card .divider {
            border: none;
            border-top: 1px solid #e3edf7;
            margin: 0 0 1.5rem;
        }
        .login-card label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.3rem;
        }
        .login-card .input-group-text {
            background: #f0f9f0;
            border-color: #ced4da;
            color: #1a6ec9;
        }
        .login-card .form-control {
            border-color: #ced4da;
            font-size: 0.95rem;
        }
        .login-card .form-control:focus {
            border-color: #1a6ec9;
            box-shadow: 0 0 0 0.18rem rgba(26,110,201,0.15);
        }
        .btn-login {
            background: linear-gradient(135deg, #1a6ec9, #28a745);
            color: #fff;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            padding: 0.6rem 0;
            width: 100%;
            letter-spacing: 0.04em;
            box-shadow: 0 4px 14px rgba(26,110,201,0.22);
            transition: opacity 0.2s;
            margin-top: 0.5rem;
        }
        .btn-login:hover {
            opacity: 0.88;
            color: #fff;
        }
        .forgot-link {
            display: block;
            text-align: center;
            margin-top: 1.1rem;
            font-size: 0.85rem;
            color: #1a6ec9;
        }
        .forgot-link:hover {
            color: #28a745;
        }
        .remember-label {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 400;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">

            <div class="logo-wrap">
                <img src="{{ asset('site/img/logo.jpeg') }}" alt="StockLite">
            </div>

            <hr class="divider">

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3" role="alert" style="font-size:0.88rem;">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    {{ $errors->first() }}
                    <button type="button" class="close py-1" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <div class="input-group">
                        <input type="email" name="email" id="email"
                               class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               value="{{ old('email') }}"
                               placeholder="seu@email.com"
                               autofocus>
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Senha</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password"
                               class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               placeholder="••••••••">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        </div>
                    </div>
                </div>

                <div class="form-group d-flex align-items-center mb-0">
                    <input type="checkbox" name="remember" id="remember" class="mr-2">
                    <label for="remember" class="remember-label mb-0">Lembrar-me</label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt mr-1"></i> Entrar
                </button>
            </form>

            <a href="{{ url('/password/reset') }}" class="forgot-link">Esqueci minha senha</a>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
