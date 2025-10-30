<?php
require 'conexao1.php';

// Recebe o termo de pesquisa se existir
$termo = (isset($_GET['termo'])) ? $_GET['termo'] : '';

// Verifica se o termo de pesquisa está vazio, se estiver executa uma consulta completa
if (empty($termo)):
	$conexao = conexao::getInstance();
	$sql = 'SELECT id_cliente AS id, cli_nome AS nome, cli_email AS email, cli_telefone AS telefone, cli_cidade AS cidade, cli_biografia AS biografia 
	        FROM clientes 
	        ORDER BY cli_nome';
	$stm = $conexao->prepare($sql);
	$stm->execute();
	$clientes = $stm->fetchAll(PDO::FETCH_OBJ);
else:
	// Executa uma consulta baseada no termo de pesquisa passado como parâmetro
	$conexao = conexao::getInstance();
	$sql = 'SELECT id_cliente AS id, cli_nome AS nome, cli_email AS email, cli_telefone AS telefone, cli_cidade AS cidade, cli_biografia AS biografia 
	        FROM clientes 
	        WHERE cli_nome LIKE :termo OR cli_email LIKE :termo 
	        ORDER BY cli_nome';
	$stm = $conexao->prepare($sql);
	$stm->bindValue(':termo', '%' . $termo . '%');
	$stm->execute();
	$clientes = $stm->fetchAll(PDO::FETCH_OBJ);
endif;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Listagem de Clientes</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/custom1.css">
</head>
<body>
    <div class='container'>
        <fieldset>
            <!-- Cabeçalho da Listagem -->
            <legend><h1>Listagem de Clientes</h1></legend>

            <!-- Formulário de Pesquisa -->
            <form action="" method="get" id='form-contato' class="form-horizontal col-md-10">
                <label class="col-md-2 control-label" for="termo">Pesquisar</label>
                <div class='col-md-7'>
                    <input type="text" class="form-control" id="termo" name="termo" placeholder="Informe o Nome ou E-mail">
                </div>
                <button type="submit" class="btn btn-primary">Pesquisar</button>
                <a href='index1.php' class="btn btn-primary">Ver Todos</a>
            </form>

            <!-- Link para página de cadastro -->
            <a href='cadastro1.php' class="btn btn-success pull-right">Cadastrar Cliente</a>
            <div class='clearfix'></div>

            <?php if (!empty($clientes)): ?>
                <!-- Tabela de Clientes -->
                <table class="table table-striped">
                    <tr class='active'>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Cidade</th>
                        <th>Biografia</th> <!-- Adicionada coluna para biografia -->
                        <th>Ação</th>
                    </tr>
                    <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cliente->nome); ?></td>
                        <td><?php echo htmlspecialchars($cliente->email); ?></td>
                        <td><?php echo htmlspecialchars($cliente->telefone); ?></td>
                        <td><?php echo htmlspecialchars($cliente->cidade); ?></td>
                        <td><?php echo htmlspecialchars($cliente->biografia); ?></td> <!-- Adicionada exibição da biografia -->
                        <td>
                            <a href='editar1.php?id=<?php echo $cliente->id; ?>' class="btn btn-primary">Editar</a>
                            <a href='javascript:void(0)' class="btn btn-danger link_exclusao" rel="<?php echo $cliente->id; ?>">Excluir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <!-- Mensagem caso não exista clientes ou não encontrado -->
                <h3 class="text-center text-primary">Não existem clientes cadastrados!</h3>
            <?php endif; ?>
        </fieldset>
    </div>
    <script type="text/javascript" src="js/custom1.js"></script>
</body>
</html>