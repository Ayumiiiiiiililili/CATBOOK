<?php
session_start();
$isCliente = isset($_SESSION['id_cliente']);

$nomeUsuario = $isCliente ? $_SESSION["cli_nome"] : null;
$avatar = $isCliente ? ($_SESSION["cli_avatar"] ?? 'img/avatar/default.png') : 'img/icone-conta.png';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catbook - Homepage do Cliente</title>
  <!-- Estilos principais -->
  <link rel="stylesheet" href="css/homepage.css">
  <link rel="stylesheet" href="css/tema.css">
  <link rel="stylesheet" href="css/acessibilidade.css">
  <link rel="stylesheet" href="css/dropdown_categorias.css">
  <style>
    .navbar-search {
      position: relative;
    }

    #suggestions {
      display: none;
      position: absolute;
      background: white;
      border: 1px solid #ccc;
      max-height: 200px;
      width: 100%;
      overflow-y: auto;
      z-index: 1000;
      font-size: 0.9rem;
      cursor: pointer;
      border-radius: 0 0 6px 6px;
    }

    #suggestions div {
      padding: 8px 12px;
      border-bottom: 1px solid #eee;
      transition: background-color 0.2s;
    }

    #suggestions div:hover {
      background-color: rgba(180, 144, 92, 0.1);
    }
  </style>
</head>
<body>
  <!-- Cabeçalho com logo e navegação -->
  <header>
    <div class="logo">
      <a href="homepage_cliente.php">
        <img src="img/logo tcc.png" alt="Logo de um gato fofo">
      </a>
      <h1>Catbook</h1>
    </div>

    <form class="navbar-search" action="#" method="get">
      <input type="text" id="search-input" name="q" placeholder="Buscar livros...">
      <div id="suggestions"></div>
    </form>

    <!-- Menu responsivo -->
    <input type="checkbox" id="nav-toggle" class="nav-toggle" />
    <label for="nav-toggle" class="nav-toggle-label">
      <span></span>
      <span></span>
      <span></span>
    </label>
    <nav>
      <a href="homepage_cliente.php">Home</a>
      <a href="resenhas.php">Previews</a>
      
      <div class="dropdown">
        <a href="#" class="dropbtn">Categorias ▼</a>
        <div class="dropdown-content">
          <a href="cate_romance.php">Romance</a>
          <a href="cate_acao.php">Ação</a>
          <a href="cate_terror.php">Terror</a>
          <a href="cate_ficcao.php">Ficção</a>
          <a href="cate_suspense.php">Suspense</a>
          <a href="cate_cientificos.php">Científicos</a>
          <a href="cate_infantis.php">Infantis</a>
        </div>
      </div>

      <?php if ($isCliente): ?>
        <a href="conta.php" title="Minha Conta" style="padding:0 8px;">
          <img src="<?php echo htmlspecialchars($avatar); ?>" alt="Conta" style="width:28px; height:28px; border-radius:50%; vertical-align:middle;">
        </a>
        <span style="color:var(--texto); font-size:0.95em; margin-right:8px;">
          <?php echo htmlspecialchars($nomeUsuario); ?>
        </span>
        <a href="logout.php">Sair</a>
      <?php else: ?>
        <a href="login.html">Log in</a>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Seção de destaque -->
  <section class="hero">
    <div class="hero-content">
      <h1>Bem-vindo, <?php echo htmlspecialchars(explode(' ', $nomeUsuario)[0]); ?>!</h1>
      <p>Explore livros, compartilhe suas resenhas e descubra novas obras com a comunidade CatBook.</p>
    </div>
    <img class="hero-cat" src="img/imagem_fundo-removebg-preview.png" alt="Gato lendo">
  </section>

  <!-- Resenhas em destaque -->
  <div class="resenhas-header">
    <h2>Latest Reviews</h2>
  </div>

  <section class="resenhas">
    <?php
    require_once 'conexao.php';

    if (!$conexao) {
      echo '<p>Erro de conexão com o banco de dados.</p>';
    } else {
      try {
        $sql = "SELECT a.av_comentario AS texto, l.li_titulo AS titulo, l.id_livro AS livro_id, c.cli_nome AS usuario, a.av_avaliacao AS avaliacao
                FROM avaliacoes a
                JOIN livros l ON a.id_livro = l.id_livro
                JOIN clientes c ON a.id_cliente = c.id_cliente
                ORDER BY a.id_avaliacao DESC
                LIMIT 4";
        $stmt = $conexao->prepare($sql);
        $stmt->execute();
        $resenhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($resenhas && count($resenhas) > 0) {
          foreach($resenhas as $row) {
            $avaliacao = isset($row['avaliacao']) ? intval($row['avaliacao']) : 5;
            $estrelas = str_repeat('★', $avaliacao) . str_repeat('☆', 5 - $avaliacao);
            
            echo '<a href="pagina_do_livro.php?livro=' . urlencode($row['titulo']) . '" class="resenha">';
            echo '<div class="resenha-cover">' . htmlspecialchars(substr($row['titulo'], 0, 20)) . '</div>';
            echo '<h3>' . htmlspecialchars($row['titulo']) . '</h3>';
            echo '<div class="resenha-author">' . htmlspecialchars($row['usuario']) . '</div>';
            echo '<div class="resenha-rating"><span>' . $estrelas . '</span></div>';
            if (isset($row['texto']) && trim($row['texto']) !== '') {
              echo '<p>' . htmlspecialchars(substr($row['texto'], 0, 100)) . '...</p>';
            } else {
              echo '<p><em>Sem resenha cadastrada.</em></p>';
            }
            echo '</a>';
          }
        } else {
          echo '<p>Nenhuma avaliação encontrada no banco.</p>';
        }
      } catch (PDOException $e) {
        echo '<p>Erro ao carregar as resenhas: ' . htmlspecialchars($e->getMessage()) . '</p>';
      }
    }
    ?>
  </section>

  <!-- Botão de alternância de tema -->
  <div class="tema">
    <div class="modo" id="modo">
      <div class="indicador">
        <img src="img/icone tema.png" alt="Alternar tema" style="width: 100%; height: 100%;">
      </div>
    </div>
  </div>

  <button class="btn-acessibilidade" onclick="toggleMenu()">
    <img src="img/acessibilidade.png" alt="Acessibilidade" style="width: 100%; border-radius: 50px;">
  </button>

  <div class="menu-acessibilidade" id="menuAcessibilidade">
    <button onclick="aumentarFonte()">🔡 Aumentar Fonte</button>
    <button id="btnLeituraHover" onclick="toggleLeituraHover()">🔊 Ativar Leitura ao Mouse</button>

<div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
      <div class="vw-plugin-top-wrapper"></div>
    </div>
</div>
<script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
<script>
    new window.VLibras.Widget('https://vlibras.gov.br/app' );
</script>

  </div>
  
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const input = document.getElementById('search-input');
      const suggestionsBox = document.getElementById('suggestions');

      input.addEventListener('input', () => {
        const val = input.value.trim();
        if (val.length < 2) {
          suggestionsBox.style.display = 'none';
          suggestionsBox.innerHTML = '';
          return;
        }

        fetch('autocomplete.php?term=' + encodeURIComponent(val))
          .then(res => res.json())
          .then(data => {
            if (!data.length) {
              suggestionsBox.style.display = 'none';
              suggestionsBox.innerHTML = '';
              return;
            }

            suggestionsBox.innerHTML = '';
            data.forEach(item => {
              const div = document.createElement('div');
              div.textContent = `${item.li_titulo} - ${item.li_autor}`;
              div.style.padding = '8px 12px';
              div.style.cursor = 'pointer';
              div.onclick = () => {
                input.value = item.li_titulo;
                suggestionsBox.style.display = 'none';
              };
              suggestionsBox.appendChild(div);
            });
            suggestionsBox.style.display = 'block';
          });
      });

      document.addEventListener('click', e => {
        if (!input.contains(e.target) && !suggestionsBox.contains(e.target)) {
          suggestionsBox.style.display = 'none';
        }
      });
    });
  </script>

  <script src="js/tema.js"></script>
  <script src="js/acessibilidade.js"></script>

  <footer>
    <p>&copy; 2025 CatBook. Todos os direitos reservados.</p>
  </footer>
</body>
</html>

