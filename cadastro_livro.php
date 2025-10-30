<?php
// Conexão com o banco de dados
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "banco";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['li_titulo']);
    $sinopse = trim($_POST['li_sinopse']);
    $genero = trim($_POST['li_genero']);
    $qtd_paginas = $_POST['li_quantidade_paginas'] ?: null;
    $editora = trim($_POST['li_editora']);
    $data_pub = $_POST['li_data_publicacao'] ?: null;
    $cidade = trim($_POST['li_cidade']);

    // Processar upload da capa
    $caminhoCapa = null;
    if (!empty($_FILES['li_capa']['name']) && $_FILES['li_capa']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['li_capa']['tmp_name']);
        finfo_close($finfo);
        if (in_array($mime, $allowed)) {
            $ext = pathinfo($_FILES['li_capa']['name'], PATHINFO_EXTENSION);
            $dir = __DIR__ . '/uploads/capas/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $filename = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $dest = $dir . $filename;
            if (move_uploaded_file($_FILES['li_capa']['tmp_name'], $dest)) {
                // caminho relativo para uso em src
                $caminhoCapa = 'uploads/capas/' . $filename;
            }
        } else {
            $mensagem = "Tipo de arquivo da capa não suportado. Use JPG, PNG, WEBP ou GIF.";
        }
    }

    $map = [
        'Romance' => 'cate_romance.php',
        'Terror' => 'cate_terror.php',
        'Ficção' => 'cate_ficcao.php',
        'Suspense' => 'cate_suspense.php',
        'Infantis' => 'cate_infantis.php',
        'Científicos' => 'cate_cientificos.php',
        'Ação' => 'cate_acao.php'
    ];

    if (empty($titulo) || empty($editora)) {
        $mensagem = "Preencha todos os campos obrigatórios!";
    } elseif (!array_key_exists($genero, $map)) {
        $mensagem = "Gênero inválido. Selecione uma opção da lista.";
    } else {
        // inserir incluindo li_capa (garanta que a coluna exista no DB)
        $sql = "INSERT INTO livros (li_titulo, li_sinopse, li_genero, li_quantidade_paginas, li_editora, li_data_publicacao, li_cidade, li_capa)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssiisss", $titulo, $sinopse, $genero, $qtd_paginas, $editora, $data_pub, $cidade, $caminhoCapa);
        if ($stmt->execute()) {
            // redireciona para a página da categoria selecionada
            header('Location: ' . $map[$genero]);
            $stmt->close();
            $conn->close();
            exit;
        } else {
            $mensagem = "Erro ao cadastrar livro: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Livro</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f8f8; }
        .container { max-width: 500px; margin: 40px auto; background: #fff; padding: 30px 35px; border-radius: 10px; box-shadow: 0 2px 10px #ccc; }
        label { display: block; margin-top: 15px; }
        input, textarea, select { width: 100%; padding: 8px 5px; margin-top: 5px; }
        button { margin-top: 20px; padding: 10px 18px; background: #4CAF50; color: #fff; border: none; border-radius: 4px; cursor:pointer;}
        .mensagem { margin: 15px 0; color: #0a7d18; }
    </style>
</head>
<body>
<div class="container">
    <h2>Cadastro de Livro</h2>
    <?php if($mensagem) echo "<div class='mensagem'>{$mensagem}</div>"; ?>
    <form method="post" action="" enctype="multipart/form-data">
        <label for="li_titulo">Título *</label>
        <input type="text" name="li_titulo" id="li_titulo" required maxlength="255">

        <label for="li_sinopse">Sinopse</label>
        <textarea name="li_sinopse" id="li_sinopse" rows="4"></textarea>

        <label for="li_genero">Gênero</label>
        <select name="li_genero" id="li_genero" required>
            <option value="">-- Selecionar gênero --</option>
            <option value="Romance">Romance</option>
            <option value="Terror">Terror</option>
            <option value="Ficção">Ficção</option>
            <option value="Suspense">Suspense</option>
            <option value="Infantis">Infantis</option>
            <option value="Científicos">Científicos</option>
            <option value="Ação">Ação</option>
        </select>

        <label for="li_quantidade_paginas">Quantidade de Páginas</label>
        <input type="number" name="li_quantidade_paginas" id="li_quantidade_paginas" min="1">

        <label for="li_editora">Editora *</label>
        <input type="text" name="li_editora" id="li_editora" required maxlength="50">


        <label for="li_data_publicacao">Data de Publicação</label>
        <input type="date" name="li_data_publicacao" id="li_data_publicacao">

        <label for="li_cidade">Cidade</label>
        <input type="text" name="li_cidade" id="li_cidade" maxlength="50">

        <label for="li_capa">Capa do Livro (imagem)</label>
        <input type="file" name="li_capa" id="li_capa" accept="image/*">

        <button type="button" onclick="window.history.back();">Voltar</button>
        <button type="submit">Cadastrar</button>
    </form>
</div>
</body>
</html>
<?php $conn->close(); ?>