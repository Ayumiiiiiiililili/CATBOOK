<?php
session_start();
$isCliente = isset($_SESSION['id_cliente']);
$nomeUsuario = $isCliente ? $_SESSION['cli_nome'] : null;
$avatar = 'img/icone-conta.png'; // avatar padrão

if ($isCliente && !empty($_SESSION['cli_avatar'])) {
    $avatar = $_SESSION['cli_avatar'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Resenhas de Livros - CatBook</title>
  <link rel="stylesheet" href="css/resenhas.css" />
  <link rel="stylesheet" href="css/dropdown_categorias.css" />
  <link rel="stylesheet" href="css/tema.css" />
  <link rel="stylesheet" href="css/acessibilidade.css" />
</head>
<body>
  <header>
    <div class="logo">
      <a href="<?php echo $isCliente ? 'homepage_cliente.php' : 'homepage.php'; ?>">
        <img src="img/logo tcc.png" alt="Logo de um gato fofo" />
      </a>
      <h1>Catbook</h1>
    </div>
    
    <form class="navbar-search" action="#" method="get">
      <input type="text" name="q" placeholder="Buscar livros..." />
      <button type="submit">🔍</button>
    </form>
    
    <input type="checkbox" id="nav-toggle" class="nav-toggle" />
    <label for="nav-toggle" class="nav-toggle-label">
      <span></span><span></span><span></span>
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
          <a href="cate-suspense.php">Suspense</a>
          <a href="cate_cientificos.php">Científicos</a>
          <a href="cate_infantis.php">Infantis</a>
        </div>
      </div>

      <?php if ($isCliente): ?>
        <a href="conta.php" title="Minha Conta" style="padding:0 8px;">
          <img id="avatar-icon" src="<?php echo htmlspecialchars($avatar); ?>" alt="Conta" style="width:28px; height:28px; border-radius:50%; vertical-align:middle;" />
        </a>
        <span style="color:var(--texto); font-size:0.95em; margin-right:8px;">
          <?php echo htmlspecialchars($nomeUsuario); ?>
        </span>
        <a href="logout.php" id="logout-link">Sair</a>
      <?php else: ?>
      <?php endif; ?>
      
      <a href="sobre.php">Sobre</a>
      <a href="contato.php">Contato</a>
    </nav>
  </header>

  <div class="conteudo-principal">
    <aside class="news-sidebar">
      <h2>Últimas Notícias</h2>
      
      <div class="news-item">
        <img src="img/livro_adichie.jpg" alt="Livro Chimamanda Ngozi Adichie" />
        <h3>Retorno literário de Chimamanda Ngozi Adichie com novo romance</h3>
        <p>Chimamanda lançou 'A Contagem dos Sonhos', seu primeiro romance após uma década, com grande repercussão no mercado editorial global e brasileiro.</p>
      </div>
      
      <div class="news-item">
        <img src="img/livro_jardim_oliveiras.jpg" alt="Livro O Jardim das Oliveiras" />
        <h3>Adélia Prado lança 'O Jardim das Oliveiras' após 10 anos sem publicar</h3>
        <p>Lenda da literatura brasileira retorna com obra que mistura poesia e prosa em reflexões sobre a vida e o tempo.</p>
      </div>
      
      <div class="news-item">
        <img src="img/livro_biografia_oswald.jpg" alt="Biografia de Oswald de Andrade" />
        <h3>Biografia 'Oswald de Andrade: Mau Selvagem' explora vida do modernista</h3>
        <p>O autor Lira Neto destaca as contradições e a genialidade do ícone da literatura e arte moderna brasileira.</p>
      </div>
      
      <div class="news-item">
        <img src="img/livro_dom_philips.jpg" alt="Livro Como Salvar a Amazônia" />
        <h3>'Como Salvar a Amazônia' de Dom Philips ganha impacto pós-lançamento</h3>
        <p>Livro finalizado por colegas traz reflexões sobre o cuidado ambiental após o assassinato do jornalista em 2022.</p>
      </div>
      
      <div class="news-item">
        <img src="img/livro_marcelo_paiva.jpg" alt="Livro O Novo Agora" />
        <h3>'O Novo Agora' de Marcelo Rubens Paiva aprofunda a temática da paternidade</h3>
        <p>Novo livro traz uma narrativa íntima e sincera, conectando memórias pessoais e os desafios cotidianos.</p>
      </div>
      
      <div class="news-item">
        <img src="img/livros_feira_sao_paulo.jpg" alt="Feira do Livro de São Paulo" />
        <h3>Feira do Livro de São Paulo aquece mercado e reúne grandes nomes da literatura</h3>
        <p>Evento atrai milhares com lançamentos, debates e sessões de autógrafos, fomentando a cultura literária no país.</p>
      </div>
    </aside>

    <main class="reviews-container" id="livros-lista">
      <!-- Livros serão carregados aqui via AJAX -->
      <!-- O script 'listar_livros.php' deve retornar o HTML formatado com a classe 'review-box' -->
    </main>
  </div>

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

  <footer>
    <p>&copy; 2025 CatBook. Todos os direitos reservados.</p>
  </footer>


  <script>
    window.addEventListener('DOMContentLoaded', () => {
      const isLoggedIn = <?php echo json_encode($isCliente || $isAutor); ?>;
      const avatarUrl = '<?php echo addslashes($avatar); ?>';
      const avatarImg = document.getElementById('avatar-icon');

      if (isLoggedIn) {
        if (avatarUrl) {
          localStorage.setItem('avatarUrl', avatarUrl);
        }
      } else {
        const storedAvatar = localStorage.getItem('avatarUrl');
        if (storedAvatar && avatarImg) {
          avatarImg.src = storedAvatar;
        }
      }

      const logoutLink = document.getElementById('logout-link');
      if (logoutLink) {
        logoutLink.addEventListener('click', () => {
          localStorage.removeItem('avatarUrl');
        });
      }
    });
  </script>

  <script src="js/tema.js"></script>
  <script src="js/acessibilidade.js"></script>
 
</body>
</html>
