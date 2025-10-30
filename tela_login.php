<?php
require 'conexao.php';

// Recebe e filtra os dados do formulário de login
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$senha = filter_input(INPUT_POST, 'senha', FILTER_UNSAFE_RAW);

if ($email && $senha) {
    $conexao = conexao::getInstance();
    $sql = "SELECT * FROM clientes WHERE cli_email = :email";
    $stm = $conexao->prepare($sql);
    $stm->bindValue(':email', $email);
    $stm->execute();
    $usuario = $stm->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $senhaArmazenada = $usuario['cli_senha'] ?? '';

        // Suporta senha em texto simples (compat) ou hash (password_hash)
        $senhaValida = false;
        if (!empty($senhaArmazenada)) {
            if (password_verify($senha, $senhaArmazenada)) {
                $senhaValida = true;
            } elseif (hash_equals($senhaArmazenada, $senha)) {
                // fallback para senha em texto simples (substituir por hash no futuro)
                $senhaValida = true;
            }
        }

        if ($senhaValida) {
            // Configura cookie de sessão para path=/ e inicia sessão
            session_set_cookie_params([
                'path' => '/',
                'httponly' => true,
                //'secure' => true, // habilitar em HTTPS
                //'samesite' => 'Lax'
            ]);
            session_start();
            session_regenerate_id(true);

            $_SESSION['id_cliente'] = $usuario['id_cliente'];
            $_SESSION['cli_nome'] = $usuario['cli_nome'];
            $_SESSION['cli_email'] = $usuario['cli_email'];
            $_SESSION['cli_cidade'] = $usuario['cli_cidade'] ?? '';
            $_SESSION['cli_instagram'] = $usuario['cli_instagram'] ?? '';
            $_SESSION['cli_datanasc'] = $usuario['cli_datanasc'] ?? '';
            $_SESSION['cli_biografia'] = $usuario['cli_biografia'] ?? '';
            // definir avatar padrão caso não exista na tabela
            $_SESSION['cli_avatar'] = $usuario['cli_avatar'] ?? 'img/icone-conta.png';

            header('Location: homepage_cliente.php');
            exit;
        }
    }

    // Login falhou
    echo "<script>alert('Email ou senha incorretos!');window.location='login.html';</script>";
    exit;
} else {
    echo "<script>alert('Preencha todos os campos!');window.location='login.html';</script>";
    exit;
}
?>



