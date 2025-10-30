<?php
session_start();
require_once 'conexao.php';

$isCliente = isset($_SESSION['id_cliente']);
$nomeUsuario = $isCliente ? $_SESSION['cli_nome'] : '';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = [];

// Normalização simples: tenta iconv e mapa se necessário
function remove_accents($str) {
    $out = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $str);
    if ($out !== false) {
        $out = preg_replace('/[^\x20-\x7E]/u', '', $out);
        return $out;
    }
    $map = [
        'Á'=>'A','À'=>'A','Â'=>'A','Ã'=>'A','Ä'=>'A','á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a',
        'É'=>'E','È'=>'E','Ê'=>'E','Ë'=>'E','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
        'Í'=>'I','Ì'=>'I','Î'=>'I','Ï'=>'I','í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
        'Ó'=>'O','Ò'=>'O','Ô'=>'O','Õ'=>'O','Ö'=>'O','ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
        'Ú'=>'U','Ù'=>'U','Û'=>'U','Ü'=>'U','ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
        'Ç'=>'C','ç'=>'c','Ñ'=>'N','ñ'=>'n','Ý'=>'Y','ý'=>'y','ÿ'=>'y'
    ];
    return strtr($str, $map);
}

if ($q !== '') {
    try {
        $pdo = conexao::getInstance();

        // 1) tentativa SQL simples com COLLATE para evitar problemas de acento
        $likeRaw = '%' . $q . '%';
        $sql = "SELECT id_livro, li_titulo, li_sinopse, li_genero, li_capa
                FROM livros
                WHERE li_titulo COLLATE utf8mb4_general_ci LIKE :q
                   OR li_sinopse COLLATE utf8mb4_general_ci LIKE :q
                   OR li_genero COLLATE utf8mb4_general_ci LIKE :q
                ORDER BY li_titulo ASC
                LIMIT 200";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':q', $likeRaw, PDO::PARAM_STR);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        error_log("buscar.php: SQL direto retornou " . count($results) . " resultados para termo='{$q}'");

        // 2) Se não encontrou nada, ou termo curto (ex.: 1 caractere), fallback em PHP
        if (empty($results) || mb_strlen($q, 'UTF-8') <= 2) {
            $results = []; // resetar
            $all = $pdo->query("SELECT id_livro, li_titulo, li_sinopse, li_genero, li_capa FROM livros")->fetchAll(PDO::FETCH_ASSOC);
            $qnorm = mb_strtolower(remove_accents($q), 'UTF-8');

            foreach ($all as $row) {
                $t = mb_strtolower(remove_accents($row['li_titulo'] ?? ''), 'UTF-8');
                $s = mb_strtolower(remove_accents($row['li_sinopse'] ?? ''), 'UTF-8');
                $g = mb_strtolower(remove_accents($row['li_genero'] ?? ''), 'UTF-8');
                if ($qnorm === '' ||
                    mb_strpos($t, $qnorm) !== false ||
                    mb_strpos($s, $qnorm) !== false ||
                    mb_strpos($g, $qnorm) !== false) {
                    $results[] = $row;
                    if (count($results) >= 200) break;
                }
            }
            error_log("buscar.php: Fallback PHP retornou " . count($results) . " resultados para termo='{$q}' (normalizado='{$qnorm}')");
        }
    } catch (PDOException $e) {
        error_log("buscar.php erro: " . $e->getMessage());
        $results = [];
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Resultados da busca: <?php echo htmlspecialchars($q); ?></title>
<link rel="stylesheet" href="css/homepage.css">
<link rel="stylesheet" href="css/perfil.css">
</head>
<body>
<header>
  <div class="logo">
    <a href="homepage.php"><img src="img/logo tcc.png" alt="CatBook"></a>
    <h1>CatBook</h1>
  </div>

  <form class="navbar-search" action="buscar.php" method="get">
    <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Buscar livros, autores...">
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

    <?php if ($isCliente): ?>
      <a href="conta.php" title="Minha Conta" style="padding:0 8px;">
        <img src="<?php echo htmlspecialchars($_SESSION['cli_avatar'] ?? 'img/icone-conta.png'); ?>" alt="Conta" style="width:28px; height:28px; border-radius:50%; vertical-align:middle;">
      </a>
      <span class="menu-username"><?php echo htmlspecialchars(explode(' ', $nomeUsuario)[0] ?? $nomeUsuario); ?></span>
      <a href="logout.php">Sair</a>
    <?php else: ?>
      <a href="login.html">Entrar</a>
      <a href="cadastro1.php">Criar conta</a>
    <?php endif; ?>
  </nav>
</header>

<main style="max-width:1000px;margin:28px auto;padding:0 18px;">
  <h2>Resultados para "<?php echo htmlspecialchars($q); ?>"</h2>

  <?php if ($q === ''): ?>
    <p>Digite um termo para buscar.</p>
  <?php else: ?>
    <?php if (count($results) === 0): ?>
      <p>Nenhum resultado encontrado.</p>
    <?php else: ?>
      <div class="resenhas" style="margin-top:12px;">
        <?php foreach ($results as $r):
          $titulo = htmlspecialchars($r['li_titulo']);
          $link = 'pagina_do_livro.php?livro=' . urlencode($r['li_titulo']);
          $sinopse = htmlspecialchars(mb_strimwidth($r['li_sinopse'] ?? '', 0, 180, '...'));
          $capa = !empty($r['li_capa']) && file_exists(__DIR__ . '/' . $r['li_capa']) ? $r['li_capa'] : 'img/livro_padrao.jpg';
        ?>
          <article style="margin-bottom:16px;padding:12px;background:#fff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.05);">
            <a href="<?php echo $link; ?>" style="display:flex;gap:12px;align-items:flex-start;text-decoration:none;color:inherit;">
              <div style="width:120px;flex:0 0 120px;"><img src="<?php echo htmlspecialchars($capa); ?>" alt="<?php echo $titulo; ?>" style="width:100%;height:100px;object-fit:cover;border-radius:8px;"></div>
              <div>
                <h3 style="margin:0 0 6px;color:#4f2b26;"><?php echo $titulo; ?></h3>
                <p style="margin:6px 0;color:#666;"><?php echo $sinopse; ?></p>
                <small style="color:#999;"><?php echo htmlspecialchars($r['li_genero'] ?? ''); ?></small>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</main>

<footer style="text-align:center;padding:20px;">&copy; 2025 CatBook</footer>
</body>
</html>
