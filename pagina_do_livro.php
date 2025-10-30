<?php
session_start();
$nomeUsuario = '';
$isCliente = isset($_SESSION['id_cliente']);

if ($isCliente) {
    $nomeUsuario = $_SESSION['cli_nome'];
}

// Conexão com o banco
require_once 'conexao.php';

// Busca o livro pelo título passado na URL - CORRIGIDO
$livro = null;
$tituloLivro = '';

// Verifica de forma segura se o parâmetro 'livro' existe
if (isset($_GET['livro']) && is_string($_GET['livro']) && trim($_GET['livro']) !== '') {
    $tituloLivro = trim($_GET['livro']);

    // Decodifica os caracteres especiais da URL
    $tituloLivroDecoded = urldecode($tituloLivro);

    // Tenta buscar com o título decodificado primeiro
    $sql = "SELECT l.* FROM livros l WHERE l.li_titulo = :titulo LIMIT 1";
    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(':titulo', $tituloLivroDecoded);
    $stmt->execute();
    $livro = $stmt->fetch(PDO::FETCH_ASSOC);

    // Se não encontrou, tenta buscar com o título original
    if (!$livro) {
        $stmt->bindValue(':titulo', $tituloLivro);
        $stmt->execute();
        $livro = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // DEBUG: Mostra informações para ajudar no diagnóstico
    if (!$livro) {
        error_log("Livro não encontrado: '$tituloLivroDecoded' ou '$tituloLivro'");
    }
}

// Definição do avatar do usuário para persistência do gatinho
$avatar = 'img/icone-conta.png'; // avatar padrão
if ($isCliente && !empty($_SESSION['cli_avatar'])) {
    $avatar = $_SESSION['cli_avatar'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Página do Livro</title>
  <link rel="stylesheet" href="css/pagina_do_livro.css" />
  <link rel="stylesheet" href="css/dropdown_categorias.css" />
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
</head>
<body>
  <!-- Cabeçalho do site -->
  <header>
    <div class="logo">
      <a href="homepage.php">
        <img src="img/logo tcc.png" alt="Logo de um gato fofo" />
      </a>
      <h1>CatBook</h1>
    </div>
    <form class="navbar-search" action="buscar.php" method="get">
      <input type="text" name="q" placeholder="Buscar livros, autores..." />
      <button type="submit">Buscar</button>
    </form>
    <nav>
      <?php if ($isCliente): ?>
        <a href="conta.php" title="Minha Conta" style="padding:0 8px;">
          <img id="avatar-icon" src="<?php echo htmlspecialchars($avatar); ?>" alt="Conta" style="width:32px; height:32px; border-radius:50%; vertical-align:middle;">
        </a>
        <span style="color:white; font-size:0.95em; margin-right:8px;">
          <?php echo htmlspecialchars($nomeUsuario); ?>
        </span>
        <a href="logout.php" id="logout-link">Sair</a>
      <?php else: ?>
        <a href="login.html">Entrar ➜</a>
      <?php endif; ?>
      <a href="resenhas.php">Resenhas</a>
      <div class="dropdown">
        <a href="#" class="dropbtn">Categorias ▼</a>
        <div class="dropdown-content">
          <a href="categoria1.php">Romance</a>
          <a href="categoria2.php">Ação</a>
          <a href="categoria3.php">Terror</a>
          <a href="categoria4.php">Ficção</a>
          <a href="categoria4.php">Suspense</a>
          <a href="categoria4.php">Científicos</a>
          <a href="categoria4.php">Infantis</a>
        </div>
      </div>
      <a href="sobre.php">Sobre</a>
      <a href="contato.php">Contato</a>
    </nav>
  </header>

  <div class="container">
    <!-- Seção de informações do livro -->
    <div class="livro-header">
      <div class="livro-imagem-com-info">
        <?php
        // use li_capa quando disponível; senão busca arquivo local como fallback
        $img_nome = '';
        if ($livro && !empty($livro['li_capa'])) {
            $img_nome = $livro['li_capa'];
            if (!file_exists(__DIR__ . '/' . $img_nome)) {
                // se o caminho relativo não existir, limpar para usar fallback
                $img_nome = '';
            }
        }
        if (!$img_nome && $livro) {
            $possiveis = [
                'img/livro_' . strtolower(preg_replace('/[^a-z0-9]/i','_', $livro['li_titulo'])) . '.jpg',
                'img/livro_' . strtolower(preg_replace('/[^a-z0-9]/i','_', $livro['li_titulo'])) . '.jfif',
                'img/livro_' . strtolower(preg_replace('/[^a-z0-9]/i','_', $livro['li_titulo'])) . '.png'
            ];
            foreach ($possiveis as $img) {
                if (file_exists(__DIR__ . '/' . $img)) {
                    $img_nome = $img;
                    break;
                }
            }
        }
        $srcCapa = $img_nome ? $img_nome : 'img/livro_padrao.jpg';
        ?>
        <img id="livro-capa" src="<?php echo htmlspecialchars($srcCapa); ?>" alt="Capa do livro" />
        <div class="autor-faixa-etaria">
          <br>
          <?php if ($livro): ?>
            <p id="livro-faixa"><strong>Editora:</strong> <?php echo htmlspecialchars($livro['li_editora'] ?? ''); ?></p>
            <p><strong>Gênero:</strong> <?php echo htmlspecialchars($livro['li_genero'] ?? ''); ?></p>
            <p><strong>Páginas:</strong> <?php echo htmlspecialchars($livro['li_quantidade_paginas'] ?? ''); ?></p>
            <p><strong>Cidade:</strong> <?php echo htmlspecialchars($livro['li_cidade'] ?? ''); ?></p>
            <p><strong>Data de Publicação:</strong> <?php echo htmlspecialchars($livro['li_data_publicacao'] ?? ''); ?></p>
            <button class="btn-favorito" id="btn-favorito" data-livro-id="<?php echo $livro['id_livro']; ?>">❤  Favoritar</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="livro-conteudo">
        <h1 id="nome-livro">
          <?php 
          if ($livro) {
              echo htmlspecialchars($livro['li_titulo']);
          } else {
              echo 'Livro não encontrado';
              if (isset($_GET['livro'])) {
                  echo ': "' . htmlspecialchars($_GET['livro']) . '"';
              }
          }
          ?>
        </h1>
        <div class="section">
          <strong>Sobre o livro:</strong>
          <p id="livro-sobre"><?php echo htmlspecialchars($livro['li_sinopse'] ?? ''); ?></p>
        </div>
      </div>
    </div>
    
    <?php if ($livro): ?>
    <br>
    <div class="text_p">
      <p><strong>Gostou deste livro ou quer fazer uma crítica?</strong> <h2>Deixe seu comentário!</h2></p>
    </div>
    <br>
    <!-- Seção de comentários e avaliações -->
    <div class="comentarios-section">
      <h2>Comentários</h2>
      <form id="form-comentario">
        <label>Nota:
          <select id="nota">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
        </label><br>
        <textarea id="texto" placeholder="Escreva seu comentário aqui..." rows="3" required></textarea>
        <button type="submit">Enviar Comentário</button>
      </form>
      <h3>Avaliações:</h3>
      <ul id="lista-avaliacoes"></ul>
    </div>
    <?php endif; ?>
  </div>

  <footer>
    <p>&copy; 2025 CatBook. Todos os direitos reservados.</p>
  </footer>

  <script src="js/pagina_do_livro.js"></script>
  <script src="js/tema.js"></script>
  <script>
    var nomeUsuarioLogado = <?php echo json_encode($nomeUsuario); ?>;
    var usuarioLogadoId = <?php echo json_encode($_SESSION['id_cliente'] ?? null); ?>;
    var livroEncontrado = <?php echo $livro ? 'true' : 'false'; ?>;
    var livroId = <?php echo json_encode($livro['id_livro'] ?? null); ?>;

document.getElementById('btn-favorito').addEventListener('click', function () {
  const btn = this;
  const livroId = btn.getAttribute('data-livro-id');

  fetch('favorito.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'id_livro=' + livroId
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert(data.message); // "Livro favoritado com sucesso!"

      btn.classList.add('animar');
      btn.textContent = '✔ Favorito';

      setTimeout(() => {
        btn.classList.remove('animar');
        btn.textContent = '❤  Favoritar';
        btn.style.borderColor = '';
        btn.style.color = '';
        btn.style.backgroundColor = '';
      }, 600);

      localStorage.setItem('favorito_' + livroId, 'true');

    } else {
      if (data.status === 'already') {
        alert(data.message); // "Livro já favoritado"
      } else {
        alert(data.message || 'Erro ao favoritar.');
      }
    }
  })
  .catch(() => alert('Erro na requisição.'));
});


    document.addEventListener('DOMContentLoaded', function() {
      const livroId = document.getElementById('btn-favorito').getAttribute('data-livro-id');
      if(localStorage.getItem('favorito_' + livroId) === 'true') {
        const btn = document.getElementById('btn-favorito');
        btn.textContent = '✔ Favorito';
        btn.style.borderColor = '#4caf50';
        btn.style.color = '#4caf50';
        btn.style.backgroundColor = 'transparent';
      }
    });
  </script>
</body>
</html>
