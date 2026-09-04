<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockLite</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            background: linear-gradient(135deg, #e8f4fd 0%, #f0f9f0 100%);
        }
        .landing-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
        }
        .landing-wrapper img.logo {
            max-width: 420px;
            width: 90%;
            margin-bottom: 2rem;
            filter: drop-shadow(0 4px 16px rgba(0,0,0,0.10));
        }
        .btn-entrar {
            background: linear-gradient(135deg, #1a6ec9, #28a745);
            color: #fff;
            font-size: 1.1rem;
            padding: 0.65rem 2.5rem;
            border-radius: 50px;
            border: none;
            box-shadow: 0 4px 14px rgba(26,110,201,0.25);
            transition: opacity 0.2s;
            text-decoration: none;
        }
        .btn-entrar:hover {
            opacity: 0.88;
            color: #fff;
            text-decoration: none;
        }
        .tagline {
            color: #6c757d;
            font-size: 1rem;
            letter-spacing: 0.06em;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="landing-wrapper">
        <img src="{{ asset('site/img/logo.jpeg') }}" alt="StockLite" class="logo">
        <p class="tagline">GERENCIAMENTO INTELIGENTE</p>
        <a href="{{ url('/login') }}" class="btn-entrar">Acessar o Sistema</a>
    </div>
</body>
</html>