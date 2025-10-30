<?php
$conn = new mysqli('localhost', 'root', '', 'banco');
if ($conn->connect_error) {
    echo '<p>Erro ao conectar ao banco de dados: ' . $conn->connect_error . '</p>';
    exit;
}

// Buscar as resenhas (avaliacoes) com informações do livro e do cliente
$sql = "SELECT 
    a.id_avaliacao,
    a.av_avaliacao,
    a.av_comentario,
    a.av_data_avaliacao, 
    l.id_livro,
    l.li_titulo,
    l.li_editora,
    l.li_genero,
    l.li_sinopse,
    c.id_cliente,
    c.cli_nome
FROM avaliacoes a
JOIN livros l ON a.id_livro = l.id_livro
JOIN clientes c ON a.id_cliente = c.id_cliente
ORDER BY a.av_data_avaliacao DESC";

$res = $conn->query($sql);

if (!$res) {
    // Exibe o erro SQL se a consulta falhar
    echo '<p style="color: red; font-weight: bold;">ERRO FATAL NA CONSULTA SQL: ' . $conn->error . '</p>';
    $conn->close();
    exit;
}

// Se não houver resultados, exibe uma mensagem
if ($res->num_rows === 0) {
    echo '<p style="font-style: italic;">Nenhuma resenha encontrada no banco de dados. Verifique se há dados na tabela "avaliacoes".</p>';
}

while ($resenha = $res->fetch_assoc()) {
    $titulo = $resenha['li_titulo'];
    $usuario = $resenha['cli_nome'];
    $avaliacao = intval($resenha['av_avaliacao']);
    $comentario = $resenha['av_comentario'] ?? '';
    $data = $resenha['av_data_avaliacao'] ?? date('Y-m-d');
    
    // Formatar data
    $data_obj = new DateTime($data);
    $data_formatada = $data_obj->format('d/m/Y');
    
    // Gerar estrelas
    $estrelas = str_repeat('★', $avaliacao) . str_repeat('☆', 5 - $avaliacao);
    
    // Procurar imagem do livro
    $img_nome = '';
    $possiveis = [
        'img/livro_' . strtolower(preg_replace('/[^a-z0-9]/i','_', $titulo)) . '.jpg',
        'img/livro_' . strtolower(preg_replace('/[^a-z0-9]/i','_', $titulo)) . '.jfif',
        'img/livro_' . strtolower(preg_replace('/[^a-z0-9]/i','_', $titulo)) . '.png'
    ];
    foreach ($possiveis as $img) {
        if (file_exists('../' . $img) || file_exists($img)) {
            $img_nome = $img;
            break;
        }
    }
    
    // Gerar avatar inicial (primeira letra do nome)
    $avatar_inicial = strtoupper(substr($usuario, 0, 1));
    
    // Estrutura do post de rede social
    echo '<a href="pagina_do_livro.php?livro=' . urlencode($titulo) . '" class="review-box" style="text-decoration: none; color: inherit;">';
    
    // Header do post (Avatar + Usuário + Data)
    echo '<div class="review-header">';
    echo '<div class="review-avatar">' . htmlspecialchars($avatar_inicial) . '</div>';
    echo '<div class="review-user-info">';
    echo '<p class="review-user-name">' . htmlspecialchars($usuario) . '</p>';
    echo '<p class="review-user-date">' . $data_formatada . '</p>';
    echo '</div>';
    echo '</div>';
    
    // Conteúdo do post (Livro + Comentário)
    echo '<div class="review-content">';
    echo '<div class="book-cover" style="background-image: url(\'' . ($img_nome ? htmlspecialchars($img_nome) : '') . '\');">' . htmlspecialchars(substr($titulo, 0, 15)) . '</div>';
    echo '<div class="review-text-content">';
    echo '<h3 class="book-title">' . htmlspecialchars($titulo) . '</h3>';
    if (!empty($comentario)) {
        echo '<p class="comment">' . htmlspecialchars(substr($comentario, 0, 150)) . (strlen($comentario) > 150 ? '...' : '') . '</p>';
    }
    echo '<div class="rating">' . $estrelas . '</div>';
    echo '</div>';
    echo '</div>';
    
    echo '</a>';
}

$conn->close();
?>
