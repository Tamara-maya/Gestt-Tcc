<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login - GESTT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* Estilo geral do corpo da página */
        body {
            margin: 0;
            background: #1a1a1a;
            font-family: 'Montserrat', Arial, sans-serif;
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        /* Animação de entrada */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Animação de saída */
        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-20px); }
        }

        /* Classe que ativa o fade-out */
        .fade-out {
            animation: fadeOut 0.6s ease-in-out forwards;
        }

        .container {
            display: flex;
            width: 1000px;
            height: 700px;
        }

        .login-box {
            background: #222;
            border-radius: 20px;
            width: 50%;
            padding: 40px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
        }

        .login-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 30px;
            letter-spacing: 2px;
        }

        .user-icon {
            width: 110px;
            height: 110px;
            background: #1a1aff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
        }

        .user-icon i {
            font-size: 5rem;
            color: #222;
        }

        .form-group {
            width: 80%;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
        }

        .form-group i {
            font-size: 1.7rem;
            margin-right: 12px;
            color: #fff;
        }

        .form-input {
            flex: 1;
            background: #333;
            border: none;
            border-radius: 20px;
            padding: 12px 18px;
            color: #fff;
            font-size: 1rem;
            outline: none;
        }

        .login-btn {
            width: 40%;
            padding: 14px 0;
            background: #1a1aff;
            color: #fff;
            border: none;
            border-radius: 20px;
            font-size: 1.1rem;
            font-weight: 700;
            margin-top: 30px;
            cursor: pointer;
            box-shadow: 0 0 0 2px #d4d400;
            transition: background 0.2s;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .login-btn:hover {
            background: #0000cc;
        }

        .side-box {
            width: 50%;
            background: #1a1aff;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transform: skew(-8deg);
            left: 90px;
        }

        .side-content {
            transform: skew(8deg);
            text-align: center;
            color: #fff;
        }

        @media (max-width: 900px) {
            .container {
                flex-direction: column;
                width: 95vw;
                height: auto;
            }

            .login-box,
            .side-box {
                width: 100%;
                border-radius: 20px;
            }

            .side-box {
                margin-top: 20px;
                border-radius: 20px;
                transform: none;
                left: 0;
            }

            .side-content {
                transform: none;
            }
        }
    </style>
</head>

<body>
    <form method='Post'>
        <div class="container">
            <div class="login-box">
                <div class="login-title">LOGIN..</div>
                <div class="user-icon">
                    <i class="bi bi-person"></i>
                </div>
                <div class="form-group">
                    <i class="bi bi-telephone"></i>
                    <input class="form-input" type="text" placeholder="TELEFONE" name="telefone" required>
                </div>
                <div class="form-group">
                    <i class="bi bi-envelope"></i>
                    <input class="form-input" type="email" placeholder="EMAIL" name="email" required>
                </div>
                <div class="form-group">
                    <i class="bi bi-lock"></i>
                    <input class="form-input" type="password" placeholder="SENHA" name="senha" required>
                </div>
                <div style="width:80%; text-align:right; margin-bottom:10px;">
                    <a href="cadastro.html" class="transition-link" style="color:#fff; text-decoration:underline; font-size:0.98rem;">Não tem cadastro? Cadastre-se</a>
                </div>
                <button class="login-btn" type="submit">LOGIN</button>
    </form>
    </div>
    <div class="side-box">
        <div class="side-content">
            <img src="logo-sem-slogan.png" alt="Logo GESTT" style="width:600px; height:600px;">
        </div>
    </div>
    </div>

    <script>
        // Captura todos os links que vão ter a transição
        document.querySelectorAll('.transition-link').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault(); // Impede que o link troque de página de imediato
                document.body.classList.add('fade-out'); // Adiciona classe de saída
                setTimeout(() => {
                    window.location.href = this.href; // Muda de página após animação
                }, 600); // Tempo igual à duração da animação no CSS
            });
        });
    </script>
</body>
</html>
