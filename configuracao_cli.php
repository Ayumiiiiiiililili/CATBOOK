<?php
session_start();
require_once 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['id_cliente']) && !isset($_SESSION['id_autor'])) {
    header('Location: login.html');
    exit;
}

// Define o tipo de usuário e dados
if (isset($_SESSION['id_cliente'])) {
    $tipo = 'cliente';
    $id = $_SESSION['id_cliente'];
    $nome = $_SESSION['cli_nome'];
    $avatar = $_SESSION['cli_avatar'] ?? 'img/avatar/default.png';
} else {
    $tipo = 'autor';
    $id = $_SESSION['id_autor'];
    $nome = $_SESSION['au_nome'];
    $avatar = $_SESSION['au_avatar'] ?? 'img/avatar/default.png';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Configurações - CatBook</title>
    <link rel="stylesheet" href="css/homepage.css">
    <link rel="stylesheet" href="css/dropdown-categorias.css">
    <link rel="stylesheet" href="css/tema.css">
    <link rel="stylesheet" href="css/acessibilidade.css">
    <style>
        body {
            background: var(--cor-fundo, #ffefd5);
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        }
        .settings-container {
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.13);
            max-width: 600px;
            margin: 120px auto 40px auto;
            padding: 38px 28px 32px 28px;
            text-align: center;
        }
        .settings-container h1 {
            color: #4f2b26;
            margin-bottom: 30px;
            font-size: 2rem;
        }
        .settings-list {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
            text-align: left;
        }
        .settings-item {
            background: #f9f5f0;
            border: 1px solid #e8d9c3;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .settings-item:hover {
            background: #fcead2;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .settings-item:last-child {
            margin-bottom: 0;
        }
        .settings-item h3 {
            color: #4f2b26;
            margin-bottom: 8px;
            font-size: 1.2rem;
            font-weight: 600;
        }
        .settings-item p {
            color: #666;
            font-size: 0.95rem;
            margin: 0;
            line-height: 1.4;
        }
        .botoes {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
        }
        .btn {
            background: #4f2b26;
            color: #fff;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 1.05rem;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        .btn:hover {
            background: #3a1f1b;
        }
        .btn-voltar {
            background: #8b5a3c;
        }
        .btn-voltar:hover {
            background: #6d4c41;
        }
        .msg-sucesso {
            color: green;
            margin-bottom: 15px;
            font-size: 1rem;
            padding: 10px;
            background: #f0fff0;
            border-radius: 5px;
            border: 1px solid #d4edda;
        }
        .msg-erro {
            color: red;
            margin-bottom: 15px;
            font-size: 1rem;
            padding: 10px;
            background: #fff0f0;
            border-radius: 5px;
            border: 1px solid #f8d7da;
        }
        
        /* Ícones para os itens de configuração */
        .settings-item {
            position: relative;
            padding-left: 60px;
        }
        .settings-item::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            background-size: contain;
            background-repeat: no-repeat;
        }
        .settings-item:nth-child(1)::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%234f2b26'%3E%3Cpath d='M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z'/%3E%3C/svg%3E");
        }
        .settings-item:nth-child(2)::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%234f2b26'%3E%3Cpath d='M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.93 6 11v5l-2 2v1h16v-1l-2-2z'/%3E%3C/svg%3E");
        }
        .settings-item:nth-child(3)::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%234f2b26'%3E%3Cpath d='M19 14v4h-2v-4h2M7 14v4H6c-.55 0-1-.45-1-1v-3h2m5-13c-1.1 0-2 .9-2 2v.29C7.12 4.84 5 7.5 5 10.5V16l-2 2v1h18v-1l-2-2v-5.5c0-3-2.12-5.66-5-6.21V3c0-1.1-.9-2-2-2z'/%3E%3C/svg%3E");
        }
        .settings-item:nth-child(4)::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%234f2b26'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.39-2.1 1.39-1.6 0-2.23-.72-2.32-1.64H8.04c.1 1.7 1.36 2.66 2.86 2.97V19h2.34v-1.67c1.52-.29 2.72-1.16 2.73-2.77-.01-2.2-1.9-2.96-3.66-3.42z'/%3E%3C/svg%3E");
        }
        .settings-item:nth-child(5)::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%234f2b26'%3E%3Cpath d='M11 18h2v-2h-2v2zm1-16C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14c-2.21 0-4 1.79-4 4h2c0-1.1.9-2 2-2s2 .9 2 2c0 2-3 1.75-3 5h2c0-2.25 3-2.5 3-5 0-2.21-1.79-4-4-4z'/%3E%3C/svg%3E");
        }

        @media (max-width: 768px) {
            .settings-container {
                max-width: 90%;
                margin: 100px auto 30px auto;
                padding: 25px 20px;
            }
            .settings-container h1 {
                font-size: 1.8rem;
            }
            .settings-item {
                padding: 15px 15px 15px 50px;
            }
            .settings-item::before {
                left: 15px;
                width: 25px;
                height: 25px;
            }
            .botoes {
                flex-direction: column;
                gap: 10px;
            }
            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <a href="<?php echo $tipo === 'cliente' ? 'homepage.php' : 'homepage_autor.php'; ?>">
                <img src="img/logo tcc.png" alt="Logo de um gato fofo">
            </a>
            <h1>CatBook</h1>
        </div>
        <form class="navbar-search" action="#" method="get">
            <input type="text" name="q" placeholder="Buscar livros, autores...">
            <button type="submit">Buscar</button>
        </form>
        <input type="checkbox" id="nav-toggle" class="nav-toggle" />
        <label for="nav-toggle" class="nav-toggle-label">
            <span></span>
            <span></span>
            <span></span>
        </label>
        <nav>
            <a href="conta.php" title="Minha Conta" style="padding:0 8px;">
                <img src="<?php echo htmlspecialchars($avatar); ?>" alt="Conta" style="width:32px; height:32px; border-radius:50%; vertical-align:middle;">
            </a>
            <span style="color:white; font-size:0.95em; margin-right:8px;">
                <?php echo htmlspecialchars($nome); ?>
            </span>
            <a href="logout.php">Sair</a>
            <a href="resenhas.php">Resenhas</a>
            <div class="dropdown">
                <a href="#" class="dropbtn">Categorias ▼</a>
                <div class="dropdown-content">
                    <a href="categoria1.php">Romance</a>
                    <a href="categoria2.php">Ação</a>
                    <a href="categoria3.php">Terror</a>
                    <a href="categoria4.php">Ficção</a>
                    <a href="categoria4.php">Suspense</a>
                    <a href="categoria4.php">Científicos</a>
                    <a href="categoria4.php">Infantis</a>
                </div>
            </div>
            <a href="sobre.php">Sobre</a>
            <a href="contato.php">Contato</a>
        </nav>
    </header>

    <div class="settings-container">
        <h1>Configurações</h1>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="msg-sucesso">
                <?php 
                switch ($_GET['success']) {
                    case 'privacy_updated':
                        echo "Configurações de privacidade atualizadas com sucesso!";
                        break;
                    case 'theme_updated':
                        echo "Tema alterado com sucesso!";
                        break;
                    case 'notifications_updated':
                        echo "Configurações de notificação atualizadas!";
                        break;
                    default:
                        echo "Alterações salvas com sucesso!";
                }
                ?>
            </div>
        <?php endif; ?>

        <ul class="settings-list">
            <li class="settings-item" onclick="window.location.href='configuracao_cli_privacidade.php'">
                <h3>Privacidade</h3>
                <p>Controle quem pode ver suas atividades e dados pessoais.</p>
            </li>
            <li class="settings-item" onclick="window.location.href='configuracao_cli_aparencia.php'">
                <h3>Aparência</h3>
                <p>Altere o tema, cores e personalização visual da plataforma.</p>
            </li>
            <li class="settings-item" onclick="window.location.href='sobre.php'">
                <h3>Sobre o CatBook</h3>
                <p>Informações sobre a plataforma, versão e desenvolvedores.</p>
            </li>
        </ul>

        <div class="botoes">
            <a href="conta.php" class="btn btn-voltar">Voltar para Minha Conta</a>
            <a href="<?php echo $tipo === 'cliente' ? 'homepage_cliente.php' : 'homepage_cliente.php'; ?>" class="btn">Página Inicial</a>
        </div>
    </div>

    <footer style="margin-top:40px; text-align:center; padding: 20px;">
        <p>&copy; 2025 CatBook. Todos os direitos reservados.</p>
    </footer>

    <script>
        // Adiciona efeito de clique nos itens de configuração
        document.addEventListener('DOMContentLoaded', function() {
            const settingsItems = document.querySelectorAll('.settings-item');
            
            settingsItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Efeito visual de clique
                    this.style.transform = 'translateY(-1px)';
                    this.style.boxShadow = '0 6px 16px rgba(0,0,0,0.15)';
                    
                    setTimeout(() => {
                        this.style.transform = '';
                        this.style.boxShadow = '';
                    }, 150);
                });
            });
        });
    </script>

    <script src="js/tema.js"></script>
    <script src="js/acessibilidade.js"></script>
</body>
</html>