<?php
// Recebe os dados do formulário
$nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$mensagem = isset($_POST['mensagem']) ? trim($_POST['mensagem']) : '';

// Validação
if ($nome && $email && $mensagem && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $to = 'catbooketec@gmail.com'; // Email de destino
    $subject = 'Contato via site CatBook';
    $body = "Nome: $nome\nEmail: $email\nMensagem:\n$mensagem";
    // Use um remetente válido do seu domínio para evitar bloqueio do mail()
    $headers = "From: contato@catbook.com\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Envia o email
    if (mail($to, $subject, $body, $headers)) {
        echo "<script>alert('Mensagem enviada com sucesso!');window.location='contato.html';</script>";
    } else {
        // Mostra erro detalhado para debug local (remova em produção)
        error_log("Erro ao enviar email para $to com assunto $subject");
        echo "<script>alert('Erro ao enviar mensagem. O servidor pode não estar configurado para envio de emails.');window.location='contato.html';</script>";
    }
} else {
    echo "<script>alert('Preencha todos os campos corretamente.');window.location='contato.html';</script>";
}
?>
