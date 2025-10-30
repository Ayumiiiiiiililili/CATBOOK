<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/custom.css">
</head>
<body>
<?php
require_once 'conexao.php';

// Helper: remove não dígitos
function somenteNumeros($s){ return preg_replace('/\D/','',$s); }

// Validação de CPF (algoritmo)
function validarCPF($cpf) {
    $cpf = somenteNumeros($cpf);
    if (strlen($cpf) !== 11) return false;
    if (preg_match('/^(.)\1*$/', $cpf)) return false;
    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) $d += $cpf[$c] * (($t + 1) - $c);
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) return false;
    }
    return true;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro1.php');
    exit;
}

$acao = $_POST['acao'] ?? '';

if ($acao !== 'incluir') {
    header('Location: cadastro1.php');
    exit;
}

// Recebe campos
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$cpf = trim($_POST['cpf'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$instagram = trim($_POST['instagram'] ?? '');
$profissao = trim($_POST['profissao'] ?? '');
$data_nasc = trim($_POST['data_nascimento'] ?? '');
$biografia = trim($_POST['biografia'] ?? '');
$senha = $_POST['senha'] ?? '';
$avatar_hidden = trim($_POST['avatar'] ?? '');

// Validações básicas
$errors = [];

if ($nome === '') $errors[] = 'Nome obrigatório.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';
$cpf_n = somenteNumeros($cpf);
if ($cpf_n === '' || !validarCPF($cpf_n)) $errors[] = 'CPF inválido.';
$tel_n = somenteNumeros($telefone);
if ($tel_n === '' || !preg_match('/^\d{11}$/', $tel_n)) $errors[] = 'Telefone inválido. Use 11 dígitos (DDD+9...).';
if ($profissao === '') $errors[] = 'Selecione a profissão.';
if ($senha === '' || strlen($senha) < 6) $errors[] = 'Senha deve ter ao menos 6 caracteres.';
if ($biografia === '') $biografia = ''; // campo pode ficar vazio, tabela exige not null -> permitimos ''

// Se houver erros volta para cadastro com alerta simples (pode trocar por exibição)
if (!empty($errors)) {
    $msg = implode('\n', $errors);
    echo "<script>alert('Erro:\\n" . addslashes($msg) . "'); window.history.back();</script>";
    exit;
}

// Processa upload de avatar (opcional)
$avatar_path = null;
if (!empty($avatar_hidden)) {
    // avatar vindo como path (hidden input from JS)
    $avatar_path = $avatar_hidden;
} elseif (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['avatar']['tmp_name']);
    finfo_close($finfo);
    if (in_array($mime, $allowed)) {
        $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $dir = __DIR__ . '/uploads/avatars/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $filename = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $dest = $dir . $filename;
        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $dest)) {
            $avatar_path = 'uploads/avatars/' . $filename;
        }
    }
}

// Inserção no banco
try {
    $pdo = conexao::getInstance();

    // verifica email único
    $stmt = $pdo->prepare("SELECT id_cliente FROM clientes WHERE cli_email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        echo "<script>alert('Este email já está cadastrado.'); window.history.back();</script>";
        exit;
    }

    // verifica cpf único
    $stmt = $pdo->prepare("SELECT id_cliente FROM clientes WHERE cli_cpf = :cpf LIMIT 1");
    $stmt->execute([':cpf' => $cpf_n]);
    if ($stmt->fetch()) {
        echo "<script>alert('Este CPF já está cadastrado.'); window.history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO clientes (cli_nome, cli_cpf, cli_telefone, cli_biografia, cli_email, cli_cidade, cli_instagram, cli_datanasc, cli_profissao, cli_senha)
            VALUES (:nome, :cpf, :telefone, :biografia, :email, :cidade, :instagram, :datanasc, :profissao, :senha)";
    $stmt = $pdo->prepare($sql);
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $params = [
        ':nome' => $nome,
        ':cpf' => $cpf_n,
        ':telefone' => $tel_n,
        ':biografia' => $biografia,
        ':email' => $email,
        ':cidade' => $_POST['cidade'] ?? null,
        ':instagram' => $instagram ?: null,
        ':datanasc' => $data_nasc ?: null,
        ':profissao' => $profissao ?: null,
        ':senha' => $senhaHash
    ];
    if ($stmt->execute($params)) {
        $newId = $pdo->lastInsertId();

        // Se avatar foi salvo como arquivo, atualiza coluna cli_avatar (se existir)
        if ($avatar_path) {
            // certifique-se que coluna cli_avatar existe; se não, ignore
            $stmtCol = $pdo->prepare("SHOW COLUMNS FROM clientes LIKE 'cli_avatar'");
            $stmtCol->execute();
            if ($stmtCol->fetch()) {
                $u = $pdo->prepare("UPDATE clientes SET cli_avatar = :avatar WHERE id_cliente = :id");
                $u->execute([':avatar' => $avatar_path, ':id' => $newId]);
            }
        }

        echo "<script>alert('Cadastro realizado com sucesso. Faça login.'); window.location='login.html';</script>";
        exit;
    } else {
        echo "<script>alert('Erro ao cadastrar. Tente novamente.'); window.history.back();</script>";
        exit;
    }
} catch (PDOException $e) {
    error_log("Erro action_cliente.php: " . $e->getMessage());
    echo "<script>alert('Erro no servidor. Tente novamente mais tarde.'); window.history.back();</script>";
    exit;
}
?>
<div class="container">
    <h2>Sistema de Cadastro</h2>
    <?php if ($mensagem != ''): ?>
        <div class="alert alert-danger">
            <ul>
                <?php echo $mensagem; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>