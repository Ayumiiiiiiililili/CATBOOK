<?php
session_start();
require_once 'conexao.php';

// Verifica se o usuário (cliente) está logado
if (!isset($_SESSION['id_cliente'])) {
    header('Location: login.html');
    exit;
}

// Define o tipo de usuário e dados
$tipo = 'cliente';
$id = $_SESSION['id_cliente'];
$nome = $_SESSION['cli_nome'];
$avatar = $_SESSION['cli_avatar'] ?? 'img/avatar/default.png';

// Inicializa a variável de mensagem
$msg = '';

// Processar o formulário de tema
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Obter a instância do PDO usando a classe conexao
        $pdo = conexao::getInstance();
        
        $tema_selecionado = $_POST['tema'] ?? 'claro';
        $tamanho_fonte = $_POST['tamanho_fonte'] ?? 'medio';
        $fonte = $_POST['fonte'] ?? 'padrao';
        $compact_mode = isset($_POST['compact_mode']) ? 1 : 0;
        
        // Verificar se já existe configuração para este usuário
        $sql_check = "SELECT id_config FROM configuracoes_aparencia WHERE id_usuario = ? AND tipo_usuario = ?";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$id, $tipo]);
        $config_existente = $stmt_check->fetch();
        
        if ($config_existente) {
            // Atualizar configuração existente
            $sql = "UPDATE configuracoes_aparencia SET tema = ?, tamanho_fonte = ?, fonte = ?, compact_mode = ? WHERE id_usuario = ? AND tipo_usuario = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$tema_selecionado, $tamanho_fonte, $fonte, $compact_mode, $id, $tipo]);
        } else {
            // Inserir nova configuração
            $sql = "INSERT INTO configuracoes_aparencia (id_usuario, tipo_usuario, tema, tamanho_fonte, fonte, compact_mode) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id, $tipo, $tema_selecionado, $tamanho_fonte, $fonte, $compact_mode]);
        }
        
        $msg = "Configurações de aparência atualizadas com sucesso!";
        
        // Redirecionar com mensagem de sucesso
        header('Location: configuracao_cli_aparencia.php?success=theme_updated');
        exit;
        
    } catch (Exception $e) {
        $msg = "Erro ao atualizar configurações: " . $e->getMessage();
    }
}

// Buscar configurações atuais de tema do banco
try {
    // Obter a instância do PDO usando a classe conexao
    $pdo = conexao::getInstance();
    
    $sql = "SELECT tema, tamanho_fonte, fonte, compact_mode FROM configuracoes_aparencia WHERE id_usuario = ? AND tipo_usuario = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id, $tipo]);
    $configuracoes_db = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($configuracoes_db) {
        $configuracoes = [
            'tema' => $configuracoes_db['tema'],
            'tamanho_fonte' => $configuracoes_db['tamanho_fonte'],
            'fonte' => $configuracoes_db['fonte'],
            'compact_mode' => (bool)$configuracoes_db['compact_mode']
        ];
    } else {
        // Configurações padrão se não existir no banco
        $configuracoes = [
            'tema' => 'claro',
            'tamanho_fonte' => 'medio',
            'fonte' => 'padrao',
            'compact_mode' => false
        ];
    }
} catch (Exception $e) {
    // Em caso de erro, usar configurações padrão
    $configuracoes = [
        'tema' => 'claro',
        'tamanho_fonte' => 'medio',
        'fonte' => 'padrao',
        'compact_mode' => false
    ];
    error_log("Erro ao carregar configurações: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Aparência - CatBook</title>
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
            max-width: 700px;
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
        .theme-section {
            margin-bottom: 25px;
        }
        .theme-item {
            background: #f9f5f0;
            border: 1px solid #e8d9c3;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }
        .theme-item:hover {
            background: #fcead2;
        }
        .theme-info {
            margin-bottom: 15px;
        }
        .theme-info h3 {
            color: #4f2b26;
            margin-bottom: 5px;
            font-size: 1.1rem;
            font-weight: 600;
        }
        .theme-info p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
            line-height: 1.4;
        }
        /* Opções de Tema */
        .theme-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }
        .theme-option {
            border: 2px solid #e8d9c3;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        .theme-option:hover {
            border-color: #b4905c;
            transform: translateY(-2px);
        }
        .theme-option.selected {
            border-color: #4f2b26;
            background: #f9f5f0;
            box-shadow: 0 4px 12px rgba(79, 43, 38, 0.2);
        }
        .theme-preview {
            width: 60px;
            height: 40px;
            border-radius: 6px;
            margin: 0 auto 8px auto;
            border: 1px solid #ddd;
        }
        .theme-claro .theme-preview {
            background: linear-gradient(135deg, #ffefd5, #fff6e5);
        }
        .theme-escuro .theme-preview {
            background: linear-gradient(135deg, #2d3748, #4a5568);
        }
        .theme-auto .theme-preview {
            background: linear-gradient(135deg, #ffefd5 50%, #2d3748 50%);
        }
        .theme-option input {
            display: none;
        }
        .theme-option label {
            cursor: pointer;
            font-size: 0.9rem;
            color: #4f2b26;
            font-weight: 500;
        }
        /* Opções de Fonte */
        .font-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        .font-option {
            border: 2px solid #e8d9c3;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        .font-option:hover {
            border-color: #b4905c;
        }
        .font-option.selected {
            border-color: #4f2b26;
            background: #f9f5f0;
        }
        .font-option input {
            display: none;
        }
        .font-padrao {
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .font-serif {
            font-family: 'Georgia', 'Times New Roman', serif;
        }
        .font-monospace {
            font-family: 'Courier New', monospace;
        }
        .font-moderna {
            font-family: 'Arial', 'Helvetica', sans-serif;
        }
        /* Tamanho de Fonte */
        .font-size-options {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .font-size-option {
            flex: 1;
            border: 2px solid #e8d9c3;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        .font-size-option:hover {
            border-color: #b4905c;
        }
        .font-size-option.selected {
            border-color: #4f2b26;
            background: #f9f5f0;
        }
        .font-size-option input {
            display: none;
        }
        .font-pequeno {
            font-size: 0.85rem;
        }
        .font-medio {
            font-size: 1rem;
        }
        .font-grande {
            font-size: 1.15rem;
        }
        /* Switch Toggle */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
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
        .toggle-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }
        .toggle-info h3 {
            color: #4f2b26;
            margin-bottom: 5px;
            font-size: 1.1rem;
            font-weight: 600;
        }
        .toggle-info p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
            line-height: 1.4;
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
        .btn-aplicar {
            background: #1565c0;
        }
        .btn-aplicar:hover {
            background: #0d47a1;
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
        .theme-note {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
        .theme-note p {
            color: #1565c0;
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.4;
        }
        .preview-section {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .preview-section h4 {
            color: #4f2b26;
            margin-bottom: 10px;
        }
        .preview-content {
            font-size: 1rem;
            line-height: 1.5;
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
            .theme-options {
                grid-template-columns: 1fr;
            }
            .font-options {
                grid-template-columns: 1fr 1fr;
            }
            .font-size-options {
                flex-direction: column;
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
            <a href="<?php echo $tipo === 'cliente' ? 'homepage_cliente.php' : 'homepage.php'; ?>">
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
        <h1>Configurações de Aparência</h1>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="msg-sucesso">
                <?php 
                switch ($_GET['success']) {
                    case 'theme_updated':
                        echo "Configurações de aparência atualizadas com sucesso!";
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

        <div class="theme-note">
            <p>🎨 Personalize a aparência do CatBook de acordo com suas preferências.</p>
        </div>

        <form method="post" autocomplete="off">
            <div class="theme-section">
                <h2>Tema de Cores</h2>
                
                <div class="theme-info">
                    <h3>Selecione o Tema</h3>
                    <p>Escolha entre temas claros, escuros ou automático (segue as configurações do seu sistema)</p>
                </div>

                <div class="theme-options">
                    <div class="theme-option theme-claro <?php echo $configuracoes['tema'] === 'claro' ? 'selected' : ''; ?>">
                        <div class="theme-preview"></div>
                        <input type="radio" id="tema-claro" name="tema" value="claro" <?php echo $configuracoes['tema'] === 'claro' ? 'checked' : ''; ?>>
                        <label for="tema-claro">Claro</label>
                    </div>
                    
                    <div class="theme-option theme-escuro <?php echo $configuracoes['tema'] === 'escuro' ? 'selected' : ''; ?>">
                        <div class="theme-preview"></div>
                        <input type="radio" id="tema-escuro" name="tema" value="escuro" <?php echo $configuracoes['tema'] === 'escuro' ? 'checked' : ''; ?>>
                        <label for="tema-escuro">Escuro</label>
                    </div>
                    
                    <div class="theme-option theme-auto <?php echo $configuracoes['tema'] === 'auto' ? 'selected' : ''; ?>">
                        <div class="theme-preview"></div>
                        <input type="radio" id="tema-auto" name="tema" value="auto" <?php echo $configuracoes['tema'] === 'auto' ? 'checked' : ''; ?>>
                        <label for="tema-auto">Automático</label>
                    </div>
                </div>
            </div>

            <div class="theme-section">
                <h2>Tipografia</h2>
                
                <div class="theme-info">
                    <h3>Tamanho da Fonte</h3>
                    <p>Ajuste o tamanho do texto para melhor legibilidade</p>
                </div>

                <div class="font-size-options">
                    <div class="font-size-option font-pequeno <?php echo $configuracoes['tamanho_fonte'] === 'pequeno' ? 'selected' : ''; ?>">
                        <input type="radio" id="fonte-pequena" name="tamanho_fonte" value="pequeno" <?php echo $configuracoes['tamanho_fonte'] === 'pequeno' ? 'checked' : ''; ?>>
                        <label for="fonte-pequena">Pequeno</label>
                    </div>
                    
                    <div class="font-size-option font-medio <?php echo $configuracoes['tamanho_fonte'] === 'medio' ? 'selected' : ''; ?>">
                        <input type="radio" id="fonte-media" name="tamanho_fonte" value="medio" <?php echo $configuracoes['tamanho_fonte'] === 'medio' ? 'checked' : ''; ?>>
                        <label for="fonte-media">Médio</label>
                    </div>
                    
                    <div class="font-size-option font-grande <?php echo $configuracoes['tamanho_fonte'] === 'grande' ? 'selected' : ''; ?>">
                        <input type="radio" id="fonte-grande" name="tamanho_fonte" value="grande" <?php echo $configuracoes['tamanho_fonte'] === 'grande' ? 'checked' : ''; ?>>
                        <label for="fonte-grande">Grande</label>
                    </div>
                </div>

                <div class="theme-info" style="margin-top: 20px;">
                    <h3>Fonte do Texto</h3>
                    <p>Escolha a fonte que melhor se adapta à sua leitura</p>
                </div>

                <div class="font-options">
                    <div class="font-option font-padrao <?php echo $configuracoes['fonte'] === 'padrao' ? 'selected' : ''; ?>">
                        <input type="radio" id="fonte-padrao" name="fonte" value="padrao" <?php echo $configuracoes['fonte'] === 'padrao' ? 'checked' : ''; ?>>
                        <label for="fonte-padrao">Padrão</label>
                    </div>
                    
                    <div class="font-option font-serif <?php echo $configuracoes['fonte'] === 'serif' ? 'selected' : ''; ?>">
                        <input type="radio" id="fonte-serif" name="fonte" value="serif" <?php echo $configuracoes['fonte'] === 'serif' ? 'checked' : ''; ?>>
                        <label for="fonte-serif">Serifada</label>
                    </div>
                    
                    <div class="font-option font-monospace <?php echo $configuracoes['fonte'] === 'monospace' ? 'selected' : ''; ?>">
                        <input type="radio" id="fonte-monospace" name="fonte" value="monospace" <?php echo $configuracoes['fonte'] === 'monospace' ? 'checked' : ''; ?>>
                        <label for="fonte-monospace">Monoespaço</label>
                    </div>
                    
                    <div class="font-option font-moderna <?php echo $configuracoes['fonte'] === 'moderna' ? 'selected' : ''; ?>">
                        <input type="radio" id="fonte-moderna" name="fonte" value="moderna" <?php echo $configuracoes['fonte'] === 'moderna' ? 'checked' : ''; ?>>
                        <label for="fonte-moderna">Moderna</label>
                    </div>
                </div>
            </div>

            <div class="theme-section">
                <h2>Layout</h2>
                
                <div class="toggle-item">
                    <div class="toggle-info">
                        <h3>Modo Compacto</h3>
                        <p>Reduz o espaçamento entre elementos para uma visualização mais compacta</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="compact_mode" <?php echo $configuracoes['compact_mode'] ? 'checked' : ''; ?>>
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
        // Seleção de opções de tema
        document.addEventListener('DOMContentLoaded', function() {
            // Tema
            const themeOptions = document.querySelectorAll('.theme-option');
            themeOptions.forEach(option => {
                option.addEventListener('click', function() {
                    themeOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                });
            });

            // Tamanho da fonte
            const fontSizeOptions = document.querySelectorAll('.font-size-option');
            fontSizeOptions.forEach(option => {
                option.addEventListener('click', function() {
                    fontSizeOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                });
            });

            // Fonte
            const fontOptions = document.querySelectorAll('.font-option');
            fontOptions.forEach(option => {
                option.addEventListener('click', function() {
                    fontOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                });
            });

            // Feedback visual nos switches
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
        });
    </script>

    <script src="js/tema.js"></script>
    <script src="js/acessibilidade.js"></script>
</body>
</html>