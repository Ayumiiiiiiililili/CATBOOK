<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['id_cliente'])) {
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit;
}

$id_cliente = $_SESSION['id_cliente'];

if (!isset($_POST['id_livro']) || empty($_POST['id_livro'])) {
    echo json_encode(['success' => false, 'message' => 'ID do livro não fornecido']);
    exit;
}

$id_livro = intval($_POST['id_livro']);
$acao = $_POST['acao'] ?? null;

try {
    if ($acao === 'remover') {
        // Executa somente a exclusão do favorito
        $sqlDelete = "DELETE FROM favoritos WHERE id_cliente = :id_cliente AND id_livro = :id_livro";
        $stmtDelete = $conexao->prepare($sqlDelete);
        $stmtDelete->bindValue(':id_cliente', $id_cliente, PDO::PARAM_INT);
        $stmtDelete->bindValue(':id_livro', $id_livro, PDO::PARAM_INT);
        $stmtDelete->execute();

        echo json_encode(['success' => true, 'message' => 'Livro removido dos favoritos']);
    } else {
        // Verifica se já está favoritado
        $sqlCheck = "SELECT 1 FROM favoritos WHERE id_cliente = :id_cliente AND id_livro = :id_livro";
        $stmtCheck = $conexao->prepare($sqlCheck);
        $stmtCheck->bindValue(':id_cliente', $id_cliente, PDO::PARAM_INT);
        $stmtCheck->bindValue(':id_livro', $id_livro, PDO::PARAM_INT);
        $stmtCheck->execute();

        if ($stmtCheck->fetch()) {
            // Livro já favoritado: apenas informa
            echo json_encode(['success' => true, 'favorito' => true, 'message' => 'Este livro já foi favoritado']);
        } else {
            // Insere nos favoritos
            $sqlInsert = "INSERT INTO favoritos (id_cliente, id_livro) VALUES (:id_cliente, :id_livro)";
            $stmtInsert = $conexao->prepare($sqlInsert);
            $stmtInsert->bindValue(':id_cliente', $id_cliente, PDO::PARAM_INT);
            $stmtInsert->bindValue(':id_livro', $id_livro, PDO::PARAM_INT);
            $stmtInsert->execute();

            echo json_encode(['success' => true, 'favorito' => true, 'message' => 'Livro adicionado aos favoritos']);
        }
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro no banco: ' . $e->getMessage()]);
}
?>
