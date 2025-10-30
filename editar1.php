<?php
require 'conexao1.php';

// Recebe o id do cliente via GET
$id_cliente = (isset($_GET['id'])) ? $_GET['id'] : '';

// Valida se existe um id e se ele é numérico
if (!empty($id_cliente) && is_numeric($id_cliente)):
    // Captura os dados do cliente solicitado
    $conexao = conexao::getInstance();
    $sql = 'SELECT id_cliente AS id, cli_nome AS nome, cli_email AS email, cli_cpf AS cpf, cli_datanasc AS data_nascimento, cli_telefone AS telefone, cli_cidade AS cidade, cli_biografia AS biografia 
            FROM clientes 
            WHERE id_cliente = :id';
    $stm = $conexao->prepare($sql);
    $stm->bindValue(':id', $id_cliente);
    $stm->execute();
    $cliente = $stm->fetch(PDO::FETCH_OBJ);

    if (!empty($cliente)):
        // Formata a data no formato nacional
        $array_data = explode('-', $cliente->data_nascimento);
        $data_formatada = $array_data[2] . '/' . $array_data[1] . '/' . $array_data[0];
    endif;
endif;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edição de Cliente</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/custom1.css">
</head>
<body>
    <div class='container'>
        <fieldset>
            <legend><h1>Formulário - Edição de Cliente</h1></legend>
            <?php if (empty($cliente)): ?>
                <h3 class="text-center text-danger">Cliente não encontrado!</h3>
            <?php else: ?>
                <form action="action_cliente.php" method="post" id='form-contato' enctype='multipart/form-data'>
                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?=$cliente->nome?>" placeholder="Infome o Nome">
                        <span class='msg-erro msg-nome'></span>
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?=$cliente->email?>" placeholder="Informe o E-mail">
                        <span class='msg-erro msg-email'></span>
                    </div>
                    <div class="form-group">
                        <label for="cpf">CPF</label>
                        <input type="cpf" class="form-control" id="cpf" maxlength="14" name="cpf" value="<?=$cliente->cpf?>" placeholder="Informe o CPF">
                        <span class='msg-erro msg-cpf'></span>
                    </div>
                    <div class="form-group">
                        <label for="data_nascimento">Data de Nascimento</label>
                        <input type="data_nascimento" class="form-control" id="data_nascimento" maxlength="10" value="<?=$data_formatada?>" name="data_nascimento">
                        <span class='msg-erro msg-data'></span>
                    </div>
                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <input type="telefone" class="form-control" id="telefone" maxlength="12" name="telefone" value="<?=$cliente->telefone?>" placeholder="Informe o Telefone">
                        <span class='msg-erro msg-telefone'></span>
                    </div>
                    <div class="form-group">
                        <label for="cidade">Cidade</label>
                        <input type="text" class="form-control" id="cidade" name="cidade" value="<?=$cliente->cidade?>" placeholder="Informe a Cidade">
                        <span class='msg-erro msg-cidade'></span>
                    </div>
                    <div class="form-group"> <!-- Adicionado campo para biografia -->
                        <label for="biografia">Biografia</label>
                        <textarea class="form-control" id="biografia" name="biografia" rows="4"><?=$cliente->biografia?></textarea>
                        <span class='msg-erro msg-biografia'></span>
                    </div>
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" name="id" value="<?=$cliente->id?>">
                    <button type="submit" class="btn btn-primary" id='botao'> Gravar </button>
                    <a href='index.php' class="btn btn-danger">Cancelar</a>
                </form>
            <?php endif; ?>
        </fieldset>
    </div>
    <script type="text/javascript" src="js/custom1.js"></script>
</body>
</html>