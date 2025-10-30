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

// Processar o formulário de privacidade
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Aqui você processaria as configurações de privacidade
        // Por enquanto, vamos simular uma atualização bem-sucedida
        $msg = "Configurações de privacidade atualizadas com sucesso!";
        
        // Redirecionar com mensagem de sucesso
        header('Location: configuracao_privacidade.php?success=privacy_updated');
        exit;
        
    } catch (Exception $e) {
        $msg = "Erro ao atualizar configurações: " . $e->getMessage();
    }
}

// Buscar configurações atuais de privacidade (simulado)
$configuracoes = [
    'perfil_publico' => true,
    'mostrar_email' => false,
    'mostrar_data_nascimento' => true,
    'receber_emails' => true,
    'compartilhar_leituras' => true,
    'mostrar_online' => true
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Privacidade - CatBook</title>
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
        }
        .settings-container h1 {
            color: #4f2b26;
            margin-bottom: 30px;
            font-size: 2rem;
            text-align: center;
        }
        .settings-container h2 {
            color: #4f2b26;
            margin: 25px 0 15px 0;
            font-size: 1.4rem;
            border-bottom: 2px solid #f3e2c7;
            padding-bottom: 8px;
        }
        .privacy-section {
            margin-bottom: 25px;
        }
        .privacy-item {
            background: #f9f5f0;
            border: 1px solid #e8d9c3;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }
        .privacy-item:hover {
            background: #fcead2;
        }
        .privacy-info {
            flex: 1;
        }
        .privacy-info h3 {
            color: #4f2b26;
            margin-bottom: 5px;
            font-size: 1.1rem;
            font-weight: 600;
        }
        .privacy-info p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
            line-height: 1.4;
        }
        /* Switch Toggle */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
            margin-left: 15px;
        }
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #4f2b26;
        }
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        .botoes {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #f3e2c7;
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
        .btn-salvar {
            background: #2e7d32;
        }
        .btn-salvar:hover {
            background: #1b5e20;
        }
        .msg-sucesso {
            color: green;
            margin-bottom: 20px;
            font-size: 1rem;
            padding: 12px;
            background: #f0fff0;
            border-radius: 8px;
            border: 1px solid #d4edda;
            text-align: center;
        }
        .msg-erro {
            color: red;
            margin-bottom: 20px;
            font-size: 1rem;
            padding: 12px;
            background: #fff0f0;
            border-radius: 8px;
            border: 1px solid #f8d7da;
            text-align: center;
        }
        .privacy-note {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
        .privacy-note p {
            color: #1565c0;
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.4;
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
            .privacy-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            .switch {
                margin-left: 0;
                align-self: flex-end;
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
        <h1>Configurações de Privacidade</h1>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="msg-sucesso">
                <?php 
                switch ($_GET['success']) {
                    case 'privacy_updated':
                        echo "Configurações de privacidade atualizadas com sucesso!";
                        break;
                    default:
                        echo "Alterações salvas com sucesso!";
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if ($msg && !isset($_GET['success'])): ?>
            <div class="msg-erro"><?php echo htmlspecialchars($msg); ?></div>
        <?php endif; ?>

        <div class="privacy-note">
            <p>💡 Controle quem pode ver suas informações e atividades no CatBook. Sua privacidade é importante para nós.</p>
        </div>

            <div class="privacy-section">
                <h2>Informações Pessoais</h2>
                
                <div class="privacy-item">
                    <div class="privacy-info">
                        <h3>Mostrar Email</h3>
                        <p>Exibir meu endereço de email publicamente</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="mostrar_email" <?php echo $configuracoes['mostrar_email'] ? 'checked' : ''; ?>>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="privacy-item">
                    <div class="privacy-info">
                        <h3>Mostrar Data de Nascimento</h3>
                        <p>Exibir minha data de nascimento no perfil</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="mostrar_data_nascimento" <?php echo $configuracoes['mostrar_data_nascimento'] ? 'checked' : ''; ?>>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <div class="privacy-section">
                <h2>Atividades e Comunicação</h2>
                
                <div class="privacy-item">
                    <div class="privacy-info">
                        <h3>Compartilhar Leituras</h3>
                        <p>Compartilhar automaticamente meus livros lidos</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="compartilhar_leituras" <?php echo $configuracoes['compartilhar_leituras'] ? 'checked' : ''; ?>>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="privacy-item">
                    <div class="privacy-info">
                        <h3>Receber Emails</h3>
                        <p>Receber notificações por email sobre atividades</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="receber_emails" <?php echo $configuracoes['receber_emails'] ? 'checked' : ''; ?>>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <div class="botoes">
                <a href="configuracao_cli.php" class="btn btn-voltar">Voltar</a>
                <button type="submit" class="btn btn-salvar">Salvar Alterações</button>
            </div>
        </form>
    </div>

    <footer style="margin-top:40px; text-align:center; padding: 20px;">
        <p>&copy; 2025 CatBook. Todos os direitos reservados.</p>
    </footer>

    <script>
        // Adiciona feedback visual aos switches
        document.addEventListener('DOMContentLoaded', function() {
            const switches = document.querySelectorAll('.switch input');
            
            switches.forEach(switchInput => {
                switchInput.addEventListener('change', function() {
                    const slider = this.nextElementSibling;
                    if (this.checked) {
                        slider.style.backgroundColor = '#4f2b26';
                    } else {
                        slider.style.backgroundColor = '#ccc';
                    }
                });
            });

            // Validação do formulário
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Aqui você pode adicionar validações específicas
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Por favor, corrija os erros antes de enviar.');
                }
            });
        });
    </script>

    <script src="js/tema.js"></script>
    <script src="js/acessibilidade.js"></script>
</body>
</html>