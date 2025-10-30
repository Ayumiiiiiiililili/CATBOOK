<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'conexao.php';  // Ajuste o caminho conforme sua estrutura
$conn = Conexao::getInstance();

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['li_titulo'] ?? '';
    $sinopse = $_POST['li_sinopse'] ?? '';
    $genero = $_POST['li_genero'] ?? '';
    $qtd_paginas = $_POST['li_quantidade_paginas'] ?? null;
    $autor = $_POST['li_autor'] ?? '';
    $editora = $_POST['li_editora'] ?? '';
    $data_pub = $_POST['li_data_publicacao'] ?? null;
    $cidade = $_POST['li_cidade'] ?? '';

    if (empty($titulo) || empty($editora)) {
        $mensagem = "Preencha todos os campos obrigatórios!";
    } else {
        $sql = "INSERT INTO livros (li_titulo, li_sinopse, li_genero, li_quantidade_paginas, li_editora, li_autor, li_data_publicacao, li_cidade)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        try {
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $errorInfo = $conn->errorInfo();
                die("Erro no prepare: " . $errorInfo[2]);
            }
            $success = $stmt->execute([$titulo, $sinopse, $genero, $qtd_paginas, $editora, $autor, $data_pub, $cidade]);
            if ($success) {
                $mensagem = "Livro cadastrado com sucesso!";
            } else {
                $errorInfo = $stmt->errorInfo();
                $mensagem = "Erro ao cadastrar livro: " . $errorInfo[2];
            }
        } catch (PDOException $e) {
            $mensagem = "Erro de banco: " . $e->getMessage();
        }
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
    <form method="post" action="">
        <label for="li_titulo">Título *</label>
        <input type="text" name="li_titulo" id="li_titulo" required maxlength="255">

        <label for="li_sinopse">Sinopse</label>
        <textarea name="li_sinopse" id="li_sinopse" rows="4"></textarea>

        <label for="li_genero">Gênero</label>
        <select style="height: 4.5vh; width: 66.5vh" name="li_genero" id="li_genero" required>
            <option value="" disabled selected>Selecione o gênero</option>
            <option href="resenhas.php?categorias=Ficção" value="Ficção">Ficção</option>
            <option value="Romance">Romance</option>
            <option value="Aventura">Aventura</option>
            <option value="Fantasia">Fantasia</option>
            <option value="Suspense">Suspense</option>
            <option value="Terror">Terror</option>
            <option value="Não-ficção">Não-ficção</option>
        </select>
        
        <label for="li_quantidade_paginas">Quantidade de Páginas</label>
        <input type="number" name="li_quantidade_paginas" id="li_quantidade_paginas" min="1">

        <label for="li_autor">Autor(a)</label>
        <input type="text" name="li_autor" id="li_autor" maxlength="50">

        <label for="li_editora">Editora *</label>
        <input type="text" name="li_editora" id="li_editora" required maxlength="50">

        <label for="li_data_publicacao">Data de Publicação</label>
        <input type="date" name="li_data_publicacao" id="li_data_publicacao">

        <label for="li_cidade">Cidade</label>
        <input type="text" name="li_cidade" id="li_cidade" maxlength="50">

        <button type="button" onclick="window.history.back();">Voltar</button>
        <button type="submit">Cadastrar</button>
    </form>
</div>
</body>
</html>
