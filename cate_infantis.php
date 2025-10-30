<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catbook - Resenhas de Livros</title>
  <!-- Estilos principais -->
  <link rel="stylesheet" href="css/homepage.css">
  <link rel="stylesheet" href="css/tema.css">
  <link rel="stylesheet" href="css/acessibilidade.css">
   <link rel="stylesheet" href="css/cate_romance.css">
  <link rel="stylesheet" href="css/dropdown_categorias.css">
</head>
<body>
  <!-- Cabeçalho com logo e navegação -->
  <header>
    <div class="logo">
      <a href="homepage.php">
        <img src="img/logo tcc.png" alt="Logo de um gato fofo">
      </a>
      <h1>Catbook</h1>
    </div>

    <form class="navbar-search" action="buscar.php" method="get">
      <input type="text" id="search-input" name="q" placeholder="Buscar livros...">
      <button type="submit">🔍</button>
      <div id="suggestions"></div>
    </form>
</div>

    <!-- Menu responsivo -->
    <input type="checkbox" id="nav-toggle" class="nav-toggle" />
    <label for="nav-toggle" class="nav-toggle-label">
      <span></span>
      <span></span>
      <span></span>
    </label>
    <nav>
    <a href="login.html">Entrar ➜</a>
      <a href="resenhas.php">Resenhas</a>
      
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

        <a href="sobre.php">Sobre</a>
        <a href="contato.php">Contato</a>

      </div>
    </nav>
  </header>


  

  <section class="resenhas">
    <?php
    require_once 'conexao.php';

    if (!$conexao) {
      echo '<p>Erro de conexão com o banco de dados.</p>';
    } else {
      try {
        // Buscar também a coluna de capa e usar padrão mais flexível (infant -> infantil/infantis)
        $sql = "SELECT id_livro, li_titulo, li_sinopse, li_genero, li_capa
                FROM livros
                WHERE LOWER(li_genero) LIKE :g
                ORDER BY li_titulo ASC";
        $stmt = $conexao->prepare($sql);
        $stmt->execute([':g' => '%infant%']);
        $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo '<h2>Categoria: Infantis</h2>';
        if ($livros) {
          foreach ($livros as $l) {
            $titulo = htmlspecialchars($l['li_titulo']);
            $sinopse = htmlspecialchars(mb_strimwidth($l['li_sinopse'] ?? '', 0, 180, '...'));
            $link = 'pagina_do_livro.php?livro=' . urlencode($l['li_titulo']);
            $capa = !empty($l['li_capa']) && file_exists(__DIR__ . '/' . $l['li_capa']) ? $l['li_capa'] : 'img/livro_padrao.jpg';
            echo '<a href="'. $link .'" class="resenha" style="display:flex;gap:12px;align-items:flex-start;">';
            echo '<div style="width:120px;flex:0 0 120px;"><img src="'.htmlspecialchars($capa).'" alt="'.htmlspecialchars($titulo).'" style="width:100%;height:100px;object-fit:cover;border-radius:8px;"></div>';
            echo '<div style="flex:1;">';
            echo '<h3>' . $titulo . '</h3>';
            echo '<p>' . $sinopse . '</p>';
            echo '</div>';
            echo '</a>';
          }
        } else {
          echo '<p>Nenhum livro encontrado nesta categoria.</p>';
        }
      } catch (PDOException $e) {
        echo '<p>Erro ao carregar os livros: ' . htmlspecialchars($e->getMessage()) . '</p>';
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
  
  <script src="js/tema.js"></script>
  <script src="js/acessibilidade.js"></script>

  <footer>
    <p>&copy; 2025 CatBook. Todos os direitos reservados.</p>
  </footer>
</body>
</html>
