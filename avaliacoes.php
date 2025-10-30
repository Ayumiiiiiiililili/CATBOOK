<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Conexão simples (mysqli)
$conn = new mysqli('localhost', 'root', '', 'banco');
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['status'=>'erro','msg'=>'Erro de conexão']);
    exit;
}

// Helper: busca id_livro por título (retorna int id ou null)
function buscarIdPorTitulo($conn, $titulo) {
    $sql = "SELECT id_livro FROM livros WHERE li_titulo = ? LIMIT 1";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('s', $titulo);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            return (int)$row['id_livro'];
        }
    }
    return null;
}

// POST - Salvar comentário (espera JSON com livro_id ou livro, nota e comentario)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verifica login
    if (!isset($_SESSION['id_cliente'])) {
        echo json_encode(['status'=>'erro','msg'=>'Faça login primeiro']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        echo json_encode(['status'=>'erro','msg'=>'Payload inválido']);
        exit;
    }

    $id_cliente = (int)$_SESSION['id_cliente'];
    $nota = isset($input['nota']) ? intval($input['nota']) : null;
    $comentario = isset($input['comentario']) ? trim($input['comentario']) : '';

    // Determina id do livro
    $id_livro = null;
    if (!empty($input['livro_id'])) {
        $id_livro = intval($input['livro_id']);
    } elseif (!empty($input['livro'])) {
        $id_livro = buscarIdPorTitulo($conn, trim($input['livro']));
    }

    if (!$id_livro) {
        echo json_encode(['status'=>'erro','msg'=>'Livro não encontrado']);
        exit;
    }
    if ($nota === null || $nota < 1 || $nota > 5) {
        echo json_encode(['status'=>'erro','msg'=>'Nota inválida']);
        exit;
    }
    if ($comentario === '') {
        echo json_encode(['status'=>'erro','msg'=>'Comentário vazio']);
        exit;
    }

    // Insere usando prepared statement
    $sql = "INSERT INTO avaliacoes (id_livro, id_cliente, av_avaliacao, av_comentario) VALUES (?, ?, ?, ?)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('iiis', $id_livro, $id_cliente, $nota, $comentario);
        if ($stmt->execute()) {
            echo json_encode(['status'=>'ok']);
        } else {
            echo json_encode(['status'=>'erro','msg'=>'Erro no banco: ' . $stmt->error]);
        }
    } else {
        echo json_encode(['status'=>'erro','msg'=>'Erro ao preparar query']);
    }
    exit;
}

// GET - Buscar comentários por livro_id (preferencial) ou por título (fallback)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id_livro = null;
    if (isset($_GET['livro_id']) && is_numeric($_GET['livro_id'])) {
        $id_livro = intval($_GET['livro_id']);
    } elseif (isset($_GET['livro']) && trim($_GET['livro']) !== '') {
        $id_livro = buscarIdPorTitulo($conn, trim($_GET['livro']));
    }

    if (!$id_livro) {
        echo json_encode([]);
        exit;
    }

    $sql = "SELECT a.av_avaliacao as nota, a.av_comentario as comentario, a.av_data_avaliacao as data, c.cli_nome as usuario, c.id_cliente AS usuario_id
            FROM avaliacoes a
            JOIN clientes c ON a.id_cliente = c.id_cliente
            WHERE a.id_livro = ?
            ORDER BY a.av_data_avaliacao DESC";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('i', $id_livro);
        $stmt->execute();
        $res = $stmt->get_result();
        $avaliacoes = [];
        while ($row = $res->fetch_assoc()) {
            $date = new DateTime($row['data']);
            $row['data'] = $date->format('d/m/Y H:i');
            $avaliacoes[] = $row;
        }
        echo json_encode($avaliacoes);
    } else {
        echo json_encode([]);
    }
    exit;
}

// Se chegou aqui, método não tratado
http_response_code(405);
echo json_encode(['status'=>'erro','msg'=>'Método não permitido']);
exit;
?>