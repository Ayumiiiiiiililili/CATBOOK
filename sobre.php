<?php
session_start();
$isCliente = isset($_SESSION['id_cliente']);
$isAutor = isset($_SESSION['id_autor']);
$nomeUsuario = $isCliente ? $_SESSION['cli_nome'] : ($isAutor ? $_SESSION['au_nome'] : null);
$avatar = 'img/icone-conta.png'; // imagem padrão

if ($isCliente && !empty($_SESSION['cli_avatar'])) {
    $avatar = $_SESSION['cli_avatar'];
} elseif ($isAutor && !empty($_SESSION['au_avatar'])) {
    $avatar = $_SESSION['au_avatar'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sobre - Catbook</title>
  <link rel="stylesheet" href="css/homepage.css" />
  <link rel="stylesheet" href="css/dropdown_categorias.css" />
  <link rel="stylesheet" href="css/tema.css" />
  <link rel="stylesheet" href="css/acessibilidade.css" />
  <style>
    .sobre-container {
      background: rgba(255,255,255,0.95);
      border-radius: 16px;
      box-shadow: 0 4px 24px #0002;
      padding: 40px 28px;
      max-width: 600px;
      width: 100%;
      margin: 120px auto 40px auto;
      text-align: left;
    }
    .sobre-container h1 {
      color: #4f2b26;
      margin-bottom: 18px;
      text-align: center;
    }
    .sobre-container p {
      font-size: 1.15rem;
      line-height: 1.7;
      margin-bottom: 0;
      color: #333;
    }
    body.dark .sobre-container {
      background: #232323;
      color: #fff;
      box-shadow: 0 4px 24px #fff1;
    }
    body.dark .sobre-container h1 {
      color: #fff;
    }
    body.dark .sobre-container p {
      color: #fff;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <a href="homepage.php">
        <img src="img/logo tcc.png" alt="Logo de um gato fofo" />
      </a>
      <h1>Catbook</h1>
    </div>
    <form class="navbar-search" action="#" method="get">
      <input type="text" name="q" placeholder="Buscar livros, autores..." />
      <button type="submit">Buscar</button>
    </form>
    <input type="checkbox" id="nav-toggle" class="nav-toggle" />
    <label for="nav-toggle" class="nav-toggle-label">
      <span></span>
      <span></span>
      <span></span>
    </label>
    <nav>
      <?php if ($isCliente || $isAutor): ?>
        <a href="conta.php" title="Minha Conta" style="padding:0 8px;">
          <img id="avatar-icon" src="<?php echo htmlspecialchars($avatar); ?>" alt="Conta"
               style="width:32px; height:32px; border-radius:50%; vertical-align:middle;" />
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
          <a href="cate_romance.php">Romance</a>
          <a href="cate_acao.php">Ação</a>
          <a href="cate_terror.php">Terror</a>
          <a href="cate_ficcao.php">Ficção</a>
          <a href="cate_suspense.php">Suspense</a>
          <a href="cate_cientificos.php">Científicos</a>
          <a href="cate_infantis.php">Infantis</a>
        </div>
      </div>
      <a href="sobre.php">Sobre</a>
      <a href="contato.php">Contato</a>
    </nav>
  </header>

  <div class="sobre-container">
    <h1>Sobre o CatBook</h1>
    <p>
      O CatBook nasceu com um propósito simples: transformar a experiência de leitura em algo ainda mais significativo, coletivo e acessível. Somos uma plataforma dedicada a quem ama livros — leitores, autores independentes e todos que acreditam que histórias merecem ser compartilhadas.
      <br /><br />
      Criado por estudantes do curso técnico de Informática para Internet da ETEC Prof. Adolpho Arruda Mello, o projeto surgiu da vontade de incentivar a leitura ativa, o pensamento crítico e o senso de comunidade. Acreditamos que cada resenha pode abrir novas perspectivas e que cada comentário pode aproximar pessoas com interesses em comum.
      <br /><br />
      Aqui, você encontra resenhas honestas, debates saudáveis, recomendações de livros de todos os gêneros — do romance à ficção científica, da fantasia ao true crime. Além disso, oferecemos um espaço acolhedor para autores independentes publicarem suas obras e alcançarem novos leitores.
      <br /><br />
      Nosso mascote — um gato que muda conforme o tema escolhido — simboliza a personalidade única do CatBook: criativa, flexível e sempre pronta para explorar novos mundos literários.
      <br /><br />
      Seja você um leitor assíduo ou alguém que está começando agora, o CatBook é um convite para descobrir, comentar, refletir e, principalmente, se conectar por meio da leitura. Porque aqui, cada história conta — inclusive a sua.
    </p>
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

  <footer style="margin-top:40px;">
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
