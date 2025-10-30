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
  <title>Contato - Catbook</title>
  <link rel="stylesheet" href="css/homepage.css" />
  <link rel="stylesheet" href="css/dropdown_categorias.css" />
  <link rel="stylesheet" href="css/tema.css" />
  <link rel="stylesheet" href="css/acessibilidade.css" />
  <style>
    /* Estilo básico para centralizar conteúdo e modo escuro, conforme pedido */
    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      background: var(--cor-fundo, #f9d6d6);
    }
    .contato-container {
      background: rgba(255,255,255,0.9);
      border-radius: 16px;
      box-shadow: 0 4px 24px #0002;
      padding: 32px 24px;
      max-width: 400px;
      width: 100%;
      text-align: center;
      margin-top: 120px;
    }
    .contato-container h1 {
      margin-bottom: 18px;
      color: #4f2b26;
    }
    .contato-container p {
      font-size: 1.1rem;
      margin: 12px 0;
    }
    .contato-container a {
      color: #4f2b26;
      text-decoration: underline;
      font-weight: bold;
      transition: color 0.2s;
    }
    .contato-container a:hover {
      color: #674f2b;
    }
    .contato-form {
      margin-top: 32px;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    .contato-form input,
    .contato-form textarea {
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #4f2b26;
      font-size: 1rem;
      width: 100%;
      resize: vertical;
    }
    .contato-form button {
      background: linear-gradient(120deg, #674f2b 0%, #4f2b26 100%);
      color: #fff6e5;
      border: none;
      border-radius: 8px;
      padding: 10px 0;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.2s;
    }
    .contato-form button:hover {
      background: #4f2b26;
    }
    .contato-social {
      margin-top: 24px;
      display: flex;
      justify-content: center;
      gap: 18px;
    }
    .contato-social a {
      color: #4f2b26;
      font-size: 1.5rem;
      text-decoration: none;
      transition: color 0.2s;
    }
    .contato-social a:hover {
      color: #674f2b;
    }
    /* Modo escuro */
    body.dark .contato-container {
      background: #232323;
      color: #fff6e5;
      box-shadow: 0 4px 24px #fff1;
    }
    body.dark .contato-container h1 {
      color: #fff6e5;
    }
    body.dark .contato-container a {
      color: #fff6e5;
    }
    body.dark .contato-container a:hover {
      color: #df6555;
    }
    body.dark .contato-form input,
    body.dark .contato-form textarea {
      background: #181818;
      color: #fff6e5;
      border: 1px solid #fff6e5;
    }
    body.dark .contato-form button {
      background: #444;
      color: #fff6e5;
    }
    body.dark .contato-form button:hover {
      background: #b4905c;
    }
    body.dark .contato-social a {
      color: #fff6e5;
    }
    body.dark .contato-social a:hover {
      color: #674f2b;
    }
    footer{
      text-align: center;
      padding: 16px 0;
      background: var(#302004);
      width: 100%;
      margin-top: auto;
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
    <nav>
      <?php if ($isCliente || $isAutor): ?>
        <a href="conta.php" title="Minha Conta" style="padding:0 8px;">
          <img id="avatar-icon" src="<?php echo htmlspecialchars($avatar); ?>" alt="Conta" style="width:32px; height:32px; border-radius:50%; vertical-align:middle;" />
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

  <div class="contato-container">
    <h1>Contato</h1>
    <p>
      E-mail: <a href="mailto:catbooketec@gmail.com">catbooketec@gmail.com</a>
    </p>
    <p>
      Telefone: <span style="font-weight:bold;">11 12345-6789</span>
    </p>
    <p>
      Endereço: Rua Ribeiro de Barros 1770 centro Pres. Prudente - SP 19015-030
    </p>
    <p>
      Horário de atendimento: Seg a Sex, 9h às 18h
    </p>
    <form class="contato-form" action="enviar_contato.php" method="post" autocomplete="off">
      <input type="text" name="nome" placeholder="Seu nome" required />
      <input type="email" name="email" placeholder="Seu e-mail" required />
      <textarea name="mensagem" rows="4" placeholder="Sua mensagem" required></textarea>
      <button type="submit">Enviar mensagem</button>
    </form>
    <div class="contato-social">
      <a href="https://www.instagram.com/" title="Instagram">📸</a>
      <a href="https://www.facebook.com/?locale=pt_BR" title="Facebook">📘</a>
      <a href="https://x.com/" title="Twitter">🐦</a>
    </div>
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

  <footer style="margin-top: 40px;">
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
