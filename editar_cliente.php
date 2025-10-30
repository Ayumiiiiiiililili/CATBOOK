<?php
session_start();
require_once 'conexao.php';

// Verifica se o cliente está logado
if (!isset($_SESSION['id_cliente'])) {
    header('Location: login.html');
    exit;
}

$id = $_SESSION['id_cliente'];
$msg = '';
$cliente = null;

// adicione a função de validação de CPF (no topo, perto do try ou antes do uso)
function validarCPF($cpf) {
    $cpf = preg_replace('/\D/', '', $cpf);
    if (strlen($cpf) !== 11) return false;
    if (preg_match('/^(.)\1*$/', $cpf)) return false;
    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) $d += $cpf[$c] * (($t + 1) - $c);
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) return false;
    }
    return true;
}

try {
    // Log para depuração
    error_log("Iniciando busca de cliente com ID: $id");

    // Busca dados atuais do cliente
    $sql = "SELECT * FROM clientes WHERE id_cliente = :id";
    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cliente === false) {
        error_log("Cliente não encontrado para ID: $id");
        unset($_SESSION['id_cliente']);
        session_destroy();
        header('Location: login.html?error=invalid_session');
        exit;
    }

    // Processa o POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = trim($_POST['nome']);
        $cidade = trim($_POST['cidade']);
        $instagram = trim($_POST['instagram']);
        $datanasc = trim($_POST['datanasc']);
        $email = trim($_POST['email']);
        $senha = trim($_POST['senha']);
        $avatar = trim($_POST['avatar']);
        $biografia = trim($_POST['biografia']);

        // Novos campos
        $cpf = isset($_POST['cpf']) ? preg_replace('/\D/', '', $_POST['cpf']) : '';
        $telefone = isset($_POST['telefone']) ? preg_replace('/\D/', '', $_POST['telefone']) : '';
        $profissao = isset($_POST['profissao']) ? trim($_POST['profissao']) : '';

        // Log dos dados recebidos
        error_log("Processando POST com dados: " . json_encode($_POST));

        // Validação básica
        if (empty($nome) || empty($email)) {
            $msg = "Nome e email são obrigatórios.";
        } elseif (!empty($cpf) && !validarCPF($cpf)) {
            $msg = "CPF inválido.";
        } elseif (!empty($telefone) && !preg_match('/^\d{11}$/', $telefone)) {
            $msg = "Telefone inválido. Use 11 dígitos (DDD + número).";
        } else {
            // Verifica se o email já está em uso por outro cliente
            if ($email !== $cliente['cli_email']) {
                $sql_check_email = "SELECT id_cliente FROM clientes WHERE cli_email = :email AND id_cliente != :id";
                $stmt_check_email = $conexao->prepare($sql_check_email);
                $stmt_check_email->bindValue(':email', $email);
                $stmt_check_email->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt_check_email->execute();
                if ($stmt_check_email->fetch()) {
                    $msg = "Este email já está em uso por outro cliente.";
                } else {
                    // CORREÇÃO: Usa os nomes de parâmetros corretos
                    $sql_update = "UPDATE clientes SET cli_nome = :nome, cli_cidade = :cidade, cli_instagram = :instagram, cli_datanasc = :datanasc, cli_email = :email";
                    
                    // Adiciona campos condicionalmente
                    if (isset($cliente['cli_biografia'])) {
                        $sql_update .= ", cli_biografia = :biografia";
                    }
                    if (isset($cliente['cli_avatar'])) {
                        $sql_update .= ", cli_avatar = :avatar";
                    }
                    if ($senha) {
                        $sql_update .= ", cli_senha = :senha";
                    }
                    // Novos campos
                    if (!empty($cpf)) {
                        $sql_update .= ", cli_cpf = :cpf";
                    }
                    if (!empty($telefone)) {
                        $sql_update .= ", cli_telefone = :telefone";
                    }
                    if (!empty($profissao)) {
                        $sql_update .= ", cli_profissao = :profissao";
                    }
                    $sql_update .= " WHERE id_cliente = :id";
                    
                    $stmt_update = $conexao->prepare($sql_update);
                    $stmt_update->bindValue(':nome', $nome);
                    $stmt_update->bindValue(':cidade', $cidade);
                    $stmt_update->bindValue(':instagram', $instagram);
                    $stmt_update->bindValue(':datanasc', $datanasc);
                    $stmt_update->bindValue(':email', $email);
                    
                    // CORREÇÃO: Usa os mesmos nomes de parâmetros do SQL
                    if (isset($cliente['cli_biografia'])) {
                        $stmt_update->bindValue(':biografia', $biografia);
                    }
                    if (isset($cliente['cli_avatar'])) {
                        $stmt_update->bindValue(':avatar', $avatar);
                    }
                    if ($senha) {
                        $stmt_update->bindValue(':senha', password_hash($senha, PASSWORD_DEFAULT));
                    }
                    // Novos binds
                    if (!empty($cpf)) {
                        $stmt_update->bindValue(':cpf', $cpf);
                    }
                    if (!empty($telefone)) {
                        $stmt_update->bindValue(':telefone', $telefone);
                    }
                    if (!empty($profissao)) {
                        $stmt_update->bindValue(':profissao', $profissao);
                    }
                    $stmt_update->bindValue(':id', $id, PDO::PARAM_INT);

                    error_log("SQL Update: " . $sql_update);
                    error_log("Avatar value: " . $avatar);
                    error_log("Biografia value: " . $biografia);

                    if ($stmt_update->execute()) {
                        // Atualiza a sessão com os novos dados
                        $_SESSION['cli_nome'] = $nome;
                        $_SESSION['cli_email'] = $email;
                        $_SESSION['cli_cidade'] = $cidade;
                        $_SESSION['cli_datanasc'] = $datanasc;
                        $_SESSION['cli_instagram'] = $instagram;
                        $_SESSION['cli_avatar'] = $avatar;
                        $_SESSION['cli_biografia'] = $biografia;
                        $_SESSION['cli_cpf'] = $cpf;
                        $_SESSION['cli_telefone'] = $telefone;
                        $_SESSION['cli_profissao'] = $profissao;
                        $msg = "Dados atualizados com sucesso!";
                        // Atualiza os dados do cliente para exibição
                        $cliente['cli_nome'] = $nome;
                        $cliente['cli_email'] = $email;
                        $cliente['cli_cidade'] = $cidade;
                        $cliente['cli_datanasc'] = $datanasc;
                        $cliente['cli_instagram'] = $instagram;
                        $cliente['cli_avatar'] = $avatar;
                        $cliente['cli_biografia'] = $biografia;
                        $cliente['cli_cpf'] = $cpf;
                        $cliente['cli_telefone'] = $telefone;
                        $cliente['cli_profissao'] = $profissao;
                        
                        error_log("Dados atualizados com sucesso para cliente ID: $id");
                    } else {
                        $errorInfo = $stmt_update->errorInfo();
                        $msg = "Erro ao atualizar dados.";
                        error_log("Erro ao executar UPDATE: " . implode(", ", $errorInfo));
                    }
                }
            } else {
                // Email não mudou - CORREÇÃO: Usa os nomes de parâmetros corretos
                $sql_update = "UPDATE clientes SET cli_nome = :nome, cli_cidade = :cidade, cli_instagram = :instagram, cli_datanasc = :datanasc, cli_email = :email";
                
                // Adiciona campos condicionalmente
                if (isset($cliente['cli_biografia'])) {
                    $sql_update .= ", cli_biografia = :biografia";
                }
                if (isset($cliente['cli_avatar'])) {
                    $sql_update .= ", cli_avatar = :avatar";
                }
                if ($senha) {
                    $sql_update .= ", cli_senha = :senha";
                }
                // Novos campos
                if (!empty($cpf)) {
                    $sql_update .= ", cli_cpf = :cpf";
                }
                if (!empty($telefone)) {
                    $sql_update .= ", cli_telefone = :telefone";
                }
                if (!empty($profissao)) {
                    $sql_update .= ", cli_profissao = :profissao";
                }
                $sql_update .= " WHERE id_cliente = :id";
                
                $stmt_update = $conexao->prepare($sql_update);
                $stmt_update->bindValue(':nome', $nome);
                $stmt_update->bindValue(':cidade', $cidade);
                $stmt_update->bindValue(':instagram', $instagram);
                $stmt_update->bindValue(':datanasc', $datanasc);
                $stmt_update->bindValue(':email', $email);
                
                // CORREÇÃO: Usa os mesmos nomes de parâmetros do SQL
                if (isset($cliente['cli_biografia'])) {
                    $stmt_update->bindValue(':biografia', $biografia);
                }
                if (isset($cliente['cli_avatar'])) {
                    $stmt_update->bindValue(':avatar', $avatar);
                }
                if ($senha) {
                    $stmt_update->bindValue(':senha', password_hash($senha, PASSWORD_DEFAULT));
                }
                // Novos binds
                if (!empty($cpf)) {
                    $stmt_update->bindValue(':cpf', $cpf);
                }
                if (!empty($telefone)) {
                    $stmt_update->bindValue(':telefone', $telefone);
                }
                if (!empty($profissao)) {
                    $stmt_update->bindValue(':profissao', $profissao);
                }
                $stmt_update->bindValue(':id', $id, PDO::PARAM_INT);

                error_log("SQL Update: " . $sql_update);
                error_log("Avatar value: " . $avatar);
                error_log("Biografia value: " . $biografia);

                if ($stmt_update->execute()) {
                    // Atualiza a sessão com os novos dados
                    $_SESSION['cli_nome'] = $nome;
                    $_SESSION['cli_email'] = $email;
                    $_SESSION['cli_cidade'] = $cidade;
                    $_SESSION['cli_datanasc'] = $datanasc;
                    $_SESSION['cli_instagram'] = $instagram;
                    $_SESSION['cli_avatar'] = $avatar;
                    $_SESSION['cli_biografia'] = $biografia;
                    $_SESSION['cli_cpf'] = $cpf;
                    $_SESSION['cli_telefone'] = $telefone;
                    $_SESSION['cli_profissao'] = $profissao;
                    $msg = "Dados atualizados com sucesso!";
                    // Atualiza os dados do cliente para exibição
                    $cliente['cli_nome'] = $nome;
                    $cliente['cli_email'] = $email;
                    $cliente['cli_cidade'] = $cidade;
                    $cliente['cli_datanasc'] = $datanasc;
                    $cliente['cli_instagram'] = $instagram;
                    $cliente['cli_avatar'] = $avatar;
                    $cliente['cli_biografia'] = $biografia;
                    $cliente['cli_cpf'] = $cpf;
                    $cliente['cli_telefone'] = $telefone;
                    $cliente['cli_profissao'] = $profissao;
                    
                    error_log("Dados atualizados com sucesso para cliente ID: $id");
                } else {
                    $errorInfo = $stmt_update->errorInfo();
                    $msg = "Erro ao atualizar dados.";
                    error_log("Erro ao executar UPDATE: " . implode(", ", $errorInfo));
                }
            }
        }
    }
} catch (PDOException $e) {
    error_log("Erro PDO em editar_cliente.php: " . $e->getMessage());
    $msg = "Erro no banco de dados: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Conta de Cliente</title>
    <link rel="stylesheet" href="css/homepage.css">
    <link rel="stylesheet" href="css/dropdown_categorias.css">
    <link rel="stylesheet" href="css/tema.css">
    <link rel="stylesheet" href="css/acessibilidade.css">
    <style>
        body {
            background: var(--cor-fundo, #ffefd5);
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        }
        .conta-container {
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.13);
            max-width: 400px;
            margin: 120px auto 40px auto;
            padding: 38px 28px 32px 28px;
            text-align: center;
        }
        .conta-container h1 {
            color: #4f2b26;
            margin-bottom: 18px;
            font-size: 2rem;
        }
        .conta-container ul {
            list-style: none;
            padding: 0;
            margin-bottom: 22px;
            text-align: left;
        }
        .conta-container li {
            font-size: 1.13rem;
            margin-bottom: 10px;
            color: #333;
            border-bottom: 1px solid #f3e2c7;
            padding-bottom: 7px;
        }
        .conta-container li:last-child {
            border-bottom: none;
        }
        .conta-container .botoes {
            display: flex;
            justify-content: space-around;
        }
        .conta-container .btn {
            background: #4f2b26;
            color: #fff;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 1.05rem;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }
        .conta-container .btn:hover {
            background: #3a1f1b;
        }
        .avatar-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #4f2b26;
        }
        .avatar-section {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .avatar-section .btn {
            margin-left: 15px;
            padding: 10px 20px;
            font-size: 0.95rem;
        }
        .input-field {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }
        .msg-sucesso {
            color: green;
            margin-bottom: 15px;
            font-size: 1rem;
        }
        .msg-erro {
            color: red;
            margin-bottom: 15px;
            font-size: 1rem;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: #fff;
            margin: 15% auto;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 300px;
            text-align: center;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
        }
        .avatar-options {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .avatar-options img {
            width: 80px;
            height: 80px;
            margin: 10px;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .avatar-options img.selected {
            border: 2px solid #4f2b26;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <a href="homepage_cliente.php">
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
                <img src="<?php echo htmlspecialchars($cliente['cli_avatar'] ?? 'img/avatar/default.png'); ?>" alt="Conta" style="width:32px; height:32px; border-radius:50%; vertical-align:middle;">
            </a>
            <span style="color:white; font-size:0.95em; margin-right:8px;">
                <?php echo htmlspecialchars($cliente['cli_nome'] ?? 'Cliente'); ?>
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

    <div class="conta-container">
        <h1>Editar Conta de Cliente</h1>
        <?php if ($msg): ?>
            <?php if (strpos($msg, 'sucesso') !== false): ?>
                <div class="msg-sucesso"><?php echo htmlspecialchars($msg); ?></div>
            <?php else: ?>
                <div class="msg-erro"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="avatar-section">
            <img src="<?php echo htmlspecialchars($cliente['cli_avatar'] ?? 'img/avatar/default.png'); ?>?v=<?php echo time(); ?>" alt="Avatar do Cliente" class="avatar-img" id="avatarPreview">
            <button type="button" class="btn" id="selectAvatarBtn">Selecionar Avatar</button>
        </div>
        <form method="post" autocomplete="off">
            <input type="hidden" name="avatar" id="selectedAvatar" value="<?php echo htmlspecialchars($cliente['cli_avatar'] ?? 'img/avatar/default.png'); ?>">
            <ul>
                <li><strong>Nome:</strong> <input type="text" name="nome" class="input-field" value="<?php echo htmlspecialchars($cliente['cli_nome'] ?? ''); ?>" required></li>
                <li><strong>Email:</strong> <input type="email" name="email" class="input-field" value="<?php echo htmlspecialchars($cliente['cli_email'] ?? ''); ?>" required></li>
                <li><strong>Cidade:</strong> <input type="text" name="cidade" class="input-field" value="<?php echo htmlspecialchars($cliente['cli_cidade'] ?? ''); ?>"></li>
                <li><strong>Instagram:</strong> <input type="text" name="instagram" class="input-field" value="<?php echo htmlspecialchars($cliente['cli_instagram'] ?? ''); ?>"></li>
                <li><strong>Data de Nascimento:</strong> <input type="date" name="datanasc" class="input-field" value="<?php echo htmlspecialchars($cliente['cli_datanasc'] ?? ''); ?>"></li>
                <li><strong>Biografia:</strong> <textarea name="biografia" class="input-field" rows="4" style="resize: vertical;"><?php echo htmlspecialchars($cliente['cli_biografia'] ?? ''); ?></textarea></li>
                <li><strong>Senha:</strong> <input type="password" name="senha" class="input-field" placeholder="Deixe em branco para não alterar"></li>
                <li><strong>CPF:</strong> <input type="text" id="cpf" name="cpf" class="input-field" value="<?php echo htmlspecialchars($cliente['cli_cpf'] ?? ''); ?>" maxlength="14" placeholder="000.000.000-00"></li>
                <li><strong>Telefone:</strong> <input type="text" name="telefone" class="input-field" value="<?php echo htmlspecialchars($cliente['cli_telefone'] ?? ''); ?>" maxlength="15" placeholder="Apenas números"></li>
                <li><strong>Profissão:</strong> <input type="text" name="profissao" class="input-field" value="<?php echo htmlspecialchars($cliente['cli_profissao'] ?? ''); ?>"></li>
            </ul>
            <div class="botoes">
                <button type="submit" class="btn">Salvar</button>
                <a href="conta.php" class="btn">Cancelar</a>
            </div>
        </form>
    </div>

    <!-- Modal para Avatares -->
    <div id="avatarModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2>Escolha um Avatar</h2>
            <div class="avatar-options">
                <img src="img/avatar/avatar_CINZA.png" alt="Avatar Cinza" data-src="img/avatar/avatar_CINZA.png" onclick="selectAvatar(this)">
                <img src="img/avatar/avatar_FRAJOLA.png" alt="Avatar Frajola" data-src="img/avatar/avatar_FRAJOLA.png" onclick="selectAvatar(this)">
                <img src="img/avatar/avatar_GINGER.png" alt="Avatar Ginger" data-src="img/avatar/avatar_GINGER.png" onclick="selectAvatar(this)">
                <img src="img/avatar/avatar_PRETO.png" alt="Avatar Preto" data-src="img/avatar/avatar_PRETO.png" onclick="selectAvatar(this)">
                <img src="img/avatar/avatar_SIAMES.png" alt="Avatar Siames" data-src="img/avatar/avatar_SIAMES.png" onclick="selectAvatar(this)">
                <img src="img/avatar/avatar_TRICOLOR.png" alt="Avatar Tricolor" data-src="img/avatar/avatar_TRICOLOR.png" onclick="selectAvatar(this)">
            </div>
        </div>
    </div>

    <footer style="margin-top:40px; text-align:center;">
        <p>&copy; 2025 CatBook. Todos os direitos reservados.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('avatarModal');
            const btn = document.getElementById('selectAvatarBtn');
            const closeBtn = document.getElementById('closeModal');
            const avatarImg = document.getElementById('avatarPreview');
            const hiddenInput = document.getElementById('selectedAvatar');

            if (btn && modal) {
                btn.onclick = function() {
                    console.log('Botão Selecionar Avatar clicado');
                    modal.style.display = 'block';
                };
            } else {
                console.error('Elementos selectAvatarBtn ou avatarModal não encontrados');
            }

            if (closeBtn) {
                closeBtn.onclick = function() {
                    console.log('Botão Fechar Modal clicado');
                    modal.style.display = 'none';
                };
            }

            if (modal) {
                window.onclick = function(event) {
                    if (event.target == modal) {
                        console.log('Clique fora do modal');
                        modal.style.display = 'none';
                    }
                };
            }

            if (avatarImg && hiddenInput) {
                window.selectAvatar = function(img) {
                    console.log('Avatar selecionado:', img.getAttribute('data-src'));
                    document.querySelectorAll('.avatar-options img').forEach(i => i.classList.remove('selected'));
                    img.classList.add('selected');
                    avatarImg.src = img.getAttribute('data-src') + '?v=' + new Date().getTime();
                    hiddenInput.value = img.getAttribute('data-src');
                    if (modal) modal.style.display = 'none';
                };
            }
        });
    </script>
    <!-- aplicar máscara/validações de formulário compartilhadas (CPF, etc.) -->
    <script src="js/cadastro.js"></script>
    <script src="js/tema.js"></script>
    <script src="js/acessibilidade.js"></script>
</body>
</html>