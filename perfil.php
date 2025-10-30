<?php
require_once 'conexao.php';

// Adicionar sessão e info do usuário para o header/menu
session_start();
$isCliente = isset($_SESSION['id_cliente']);
$nomeUsuarioSess = $isCliente ? $_SESSION['cli_nome'] : '';

$userId = isset($_GET['user_id']) && is_numeric($_GET['user_id']) ? intval($_GET['user_id']) : 0;
if ($userId <= 0) {
    http_response_code(400);
    echo "Usuário inválido.";
    exit;
}

try {
    // Verifica se coluna cli_avatar existe
    $hasAvatar = false;
    try {
        $colStmt = $conexao->prepare("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'clientes' AND COLUMN_NAME = 'cli_avatar' LIMIT 1");
        $colStmt->execute();
        $hasAvatar = (bool)$colStmt->fetch();
    } catch (Exception $e) {
        // se falhar, manter false
        error_log("perfil.php: falha ao checar coluna cli_avatar: " . $e->getMessage());
        $hasAvatar = false;
    }

    // Monta SELECT adaptado
    if ($hasAvatar) {
        $sql = "SELECT id_cliente, cli_nome, cli_cidade, cli_instagram, cli_biografia, cli_avatar FROM clientes WHERE id_cliente = :id LIMIT 1";
    } else {
        $sql = "SELECT id_cliente, cli_nome, cli_cidade, cli_instagram, cli_biografia FROM clientes WHERE id_cliente = :id LIMIT 1";
    }

    $stmt = $conexao->prepare($sql);
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(404);
        echo "Perfil não encontrado.";
        exit;
    }

    // garante chave cli_avatar para uso posterior
    if (!$hasAvatar) {
        $user['cli_avatar'] = null;
    }

    // Busca resenhas públicas do usuário
    $sql2 = "SELECT a.av_comentario AS texto, a.av_avaliacao AS nota, a.av_data_avaliacao AS data, l.li_titulo AS titulo, l.id_livro AS livro_id
             FROM avaliacoes a
             JOIN livros l ON a.id_livro = l.id_livro
             WHERE a.id_cliente = :id
             ORDER BY a.av_data_avaliacao DESC";
    $stmt2 = $conexao->prepare($sql2);
    $stmt2->execute([':id' => $userId]);
    $resenhas = $stmt2->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro perfil.php: " . $e->getMessage());
    // Mensagem amigável para o usuário; detalhe já foi registrado no log
    echo "<!doctype html><html><body><h2>Erro ao carregar perfil</h2><p>Tente novamente mais tarde.</p></body></html>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Perfil de <?php echo htmlspecialchars($user['cli_nome']); ?></title>
<link rel="stylesheet" href="css/homepage.css">
<link rel="stylesheet" href="css/tema.css">
<link rel="stylesheet" href="css/perfil.css"> <!-- novo CSS -->
</head>
<body>
<!-- substitua o bloco <header> atual por este header completo (menu + busca) -->
<header>
  <div class="logo">
    <a href="homepage.php"><img src="img/logo tcc.png" alt="CatBook"></a>
    <h1>CatBook</h1>
  </div>

  <form class="navbar-search" action="buscar.php" method="get">
    <input type="text" name="q" placeholder="Buscar livros, autores..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
    <button type="submit">Buscar</button>
  </form>

  <input type="checkbox" id="nav-toggle" class="nav-toggle" />
  <label for="nav-toggle" class="nav-toggle-label">
    <span></span><span></span><span></span>
  </label>

  <nav>
    <a href="homepage.php">Home</a>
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

    <?php if ($isCliente): ?>
      <a href="conta.php" title="Minha Conta" style="padding:0 8px;">
        <img src="<?php echo htmlspecialchars($_SESSION['cli_avatar'] ?? 'img/icone-conta.png'); ?>" alt="Conta" style="width:28px; height:28px; border-radius:50%; vertical-align:middle;">
      </a>
      <span class="menu-username"><?php echo htmlspecialchars(explode(' ', $nomeUsuarioSess)[0] ?? $nomeUsuarioSess); ?></span>
      <a href="logout.php">Sair</a>
    <?php else: ?>
      <a href="login.html">Entrar</a>
      <a href="cadastro1.php">Criar conta</a>
    <?php endif; ?>
  </nav>
</header>

<main style="max-width:900px;margin:40px auto;padding:20px;">
  <section style="display:flex;gap:20px;align-items:center;">
    <img src="<?php echo htmlspecialchars($user['cli_avatar'] ?? 'img/icone-conta.png'); ?>" alt="Avatar" style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid #4f2b26;">
    <div>
      <h2><?php echo htmlspecialchars($user['cli_nome']); ?></h2>
      <p><strong>Cidade:</strong> <?php echo htmlspecialchars($user['cli_cidade'] ?? '—'); ?></p>
      <?php if (!empty($user['cli_instagram'])): ?>
        <p><strong>Instagram:</strong> <?php echo htmlspecialchars($user['cli_instagram']); ?></p>
      <?php endif; ?>
    </div>
  </section>

  <?php if (!empty($user['cli_biografia'])): ?>
  <section style="margin-top:18px;background:#f9f5f0;padding:14px;border-radius:8px;">
    <h3>Biografia</h3>
    <p><?php echo nl2br(htmlspecialchars($user['cli_biografia'])); ?></p>
  </section>
  <?php endif; ?>

  <section style="margin-top:20px;">
    <h3>Resenhas de <?php echo htmlspecialchars($user['cli_nome']); ?></h3>
    <?php if ($resenhas && count($resenhas) > 0): ?>
      <?php foreach ($resenhas as $r): ?>
        <article style="border-bottom:1px solid #eee;padding:12px 0;">
          <a href="pagina_do_livro.php?livro=<?php echo urlencode($r['titulo']); ?>" style="font-weight:600;color:#4f2b26;text-decoration:none;"><?php echo htmlspecialchars($r['titulo']); ?></a>
          <div style="font-size:0.9rem;color:#666;">
            <?php
              $dt = '';
              if (!empty($r['data'])) {
                  try {
                      $dt = (new DateTime($r['data']))->format('d/m/Y H:i');
                  } catch(Exception $ex) {
                      $dt = htmlspecialchars($r['data']);
                  }
              }
              echo $dt . ' — Nota: ' . htmlspecialchars($r['nota']) . '/5';
            ?>
          </div>
          <p style="margin-top:8px;"><?php echo $r['texto'] ? nl2br(htmlspecialchars($r['texto'])) : '<em>Sem comentário.</em>'; ?></p>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Este usuário ainda não publicou resenhas.</p>
    <?php endif; ?>
  </section>
</main>

<footer style="text-align:center;padding:20px;">
  <p>&copy; 2025 CatBook</p>
</footer>
</body>
</html>
