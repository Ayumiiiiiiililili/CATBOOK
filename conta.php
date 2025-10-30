<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$isCliente = isset($_SESSION['id_cliente']);
$isAutor = isset($_SESSION['id_autor']);

// Redireciona se for autor
if ($isAutor) {
    header('Location: conta_autor.php');
    exit;
}

if ($isCliente) {
    $tipo = 'cliente';
    $nome = $_SESSION['cli_nome'];
    $email = $_SESSION['cli_email'];
    $cidade = $_SESSION['cli_cidade'] ?? '';
    $instagram = $_SESSION['cli_instagram'] ?? '';
    $datanasc = $_SESSION['cli_datanasc'] ?? '';
    $biografia = $_SESSION['cli_biografia'] ?? '';
    $avatar = $_SESSION['cli_avatar'] ?? 'img/icone-conta.png';
} else {
    header('Location: login.html');
    exit;
}

require_once 'conexao.php';

$id_cliente = $_SESSION['id_cliente'];

// --- Nova seção: exclusão de conta via POST (executar antes de carregar favoritos) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_account']) && $isCliente) {
    try {
        // Iniciar transação
        $conexao->beginTransaction();

        // Remover dependências primeiro (avaliacoes, favoritos, livrosfavoritos)
        $delAval = $conexao->prepare("DELETE FROM avaliacoes WHERE id_cliente = :id");
        $delAval->execute([':id' => $id_cliente]);

        $delFav = $conexao->prepare("DELETE FROM favoritos WHERE id_cliente = :id");
        $delFav->execute([':id' => $id_cliente]);

        $delLivFav = $conexao->prepare("DELETE FROM livrosfavoritos WHERE id_cliente = :id");
        $delLivFav->execute([':id' => $id_cliente]);

        // Finalmente, remover o cliente
        $delCli = $conexao->prepare("DELETE FROM clientes WHERE id_cliente = :id");
        $delCli->execute([':id' => $id_cliente]);

        $conexao->commit();

        // Encerrar sessão e redirecionar para homepage
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();

        header('Location: homepage.php?conta_excluida=1');
        exit;
    } catch (PDOException $e) {
        $conexao->rollBack();
        error_log("Erro ao excluir conta (id {$id_cliente}): " . $e->getMessage());
        $erroExclusao = "Não foi possível excluir a conta no momento. Tente novamente mais tarde.";
    }
}
// --- fim: exclusão de conta ---

// Busca livros favoritos do usuário
try {
    $hasFavoritos = (bool)$conexao->query("SHOW TABLES LIKE 'favoritos'")->fetch();
    $hasLivrosFavoritos = (bool)$conexao->query("SHOW TABLES LIKE 'livrosfavoritos'")->fetch();
    $favoritosSchemaIssue = false;

    if ($hasFavoritos) {
        $stmt = $conexao->prepare("
            SELECT l.id_livro, l.li_titulo, l.li_editora AS li_autor, l.li_capa
            FROM favoritos f
            JOIN livros l ON f.id_livro = l.id_livro
            WHERE f.id_cliente = :id_cliente
            ORDER BY f.id_favorito DESC
        ");
        $stmt->execute([':id_cliente' => $id_cliente]);
        $livrosFavoritos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif ($hasLivrosFavoritos) {
        $col = $conexao->prepare("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'livrosfavoritos' AND COLUMN_NAME = 'id_livro'");
        $col->execute();
        if ($col->fetch()) {
            $stmt = $conexao->prepare("
                SELECT l.id_livro, l.li_titulo, l.li_editora AS li_autor, l.li_capa
                FROM livrosfavoritos lf
                JOIN livros l ON lf.id_livro = l.id_livro
                WHERE lf.id_cliente = :id_cliente
                ORDER BY lf.id_favorito DESC
            ");
            $stmt->execute([':id_cliente' => $id_cliente]);
            $livrosFavoritos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $livrosFavoritos = [];
            $favoritosSchemaIssue = true;
            error_log("Tabela 'livrosfavoritos' encontrada, mas sem coluna id_livro. Não foi possível recuperar favoritos para cliente {$id_cliente}.");
        }
    } else {
        $livrosFavoritos = [];
        error_log("Nenhuma tabela de favoritos encontrada ao acessar conta.php (usuário id: {$id_cliente}).");
    }
} catch (PDOException $e) {
    error_log("Erro PDO em conta.php: " . $e->getMessage());
    $livrosFavoritos = [];
}

// calcula número de bolinhas - 2 itens por slide (ajuste conforme seu carrossel)
$itensPorSlide = 2;
$totalLivros = count($livrosFavoritos);
$numBolinhas = ceil($totalLivros / $itensPorSlide);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Minha Conta</title>
<link rel="stylesheet" href="css/homepage.css">
<link rel="stylesheet" href="css/tema.css">
<link rel="stylesheet" href="css/dropdown_categorias.css">
<link rel="stylesheet" href="css/acessibilidade.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
body {
    background: var(--cor-fundo, #ffefd5);
    min-height: 100vh;
    margin: 0;
    font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
}
.conta-container {
    background: rgba(255,255,255,0.97);
    border-radius: 20px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    width: 1000px;
    margin: 100px auto 50px auto;
    padding: 40px;
    text-align: center;
}
.conta-container h1 {
    color: #4f2b26;
    margin-bottom: 40px;
    font-size: 2.5rem;
    font-weight: 600;
    text-align: center;
}

.conta-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: start;
}

.user-info-column {
    background: #f9f5f0;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.favorite-books-column, .favorite-books-column-2 {
    background: #f9f5f0;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    width: 610px;
}

.favorite-books-column-2{
    width: 540px;
}

.avatar-section {
    text-align: center;
    margin-bottom: 30px;
}

.avatar-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #4f2b26;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    margin-bottom: 15px;
}

.user-name {
    font-size: 1.5rem;
    color: #4f2b26;
    font-weight: 600;
    margin-bottom: 5px;
}

.user-role {
    color: #8b5a3c;
    font-style: italic;
    margin-bottom: 20px;
}

.info-list {
    list-style: none;
    padding: 0;
    margin: 0;
    text-align: left;
}

.info-list li {
    padding: 15px 0;
    border-bottom: 1px solid #e8d9c3;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.info-list li:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 600;
    color: #4f2b26;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 1.1rem;
    color: #333;
    font-weight: 500;
}

.empty-field {
    color: #888;
    font-style: italic;
}

.botoes {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 30px;
}

.btn {
    background: #4f2b26;
    color: #fff;
    padding: 15px 25px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 1.1rem;
    transition: all 0.2s ease;
    font-weight: 500;
    text-align: center;
    border: none;
    cursor: pointer;
}

.btn:hover {
    background: #79463eff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(121, 64, 64, 0.77);
}

.btn-editar {
    background: #8b5a3c;
}

.btn-editar:hover {
    background: #6d4c41;
}

.btn-sair {
    background: #c62828;
}

.btn-sair:hover {
    background: #b71c1c;
}
.btn-config {
    background: #68311eff;
}

.btn-sa:hover {
    background: #8b5a3c;
}

/* Estilos do Carrossel */
.favorite-books-column h2 {
    color: #4f2b26;
    margin-bottom: 30px;
    text-align: center;
    font-size: 1.8rem;
    font-weight: 600;
}

.carousel-container {
    position: relative;
    margin-bottom: 20px;
}

.carousel {
    overflow: hidden;
    border-radius: 12px;
}

.carousel-inner {
    display: flex;
    transition: transform 0.5s ease;
    gap: 20px;
}

.carousel-item {
    flex: 0 0 calc(50% - 10px);
    display: flex;
    flex-direction: column;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.carousel-item:hover {
    transform: translateY(-5px);
}

.btn.desfavoritar-btn {
  margin-top: 10px;
  padding: 2px 8px;
  background-color: #fff;
  color: #8b5a3c;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
.btn.desfavoritar-btn:hover {
  background-color: #8b5a3c8c;
}

.book-cover {
    height: 200px;
    background: linear-gradient(135deg, #4f2b26, #8b5a3c);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
}

.book-info {
    padding: 20px;
    text-align: center;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.book-info h4 {
    margin-bottom: 8px;
    color: #4f2b26;
    font-size: 1.2rem;
    font-weight: 600;
}

.book-info p {
    color: #8b5a3c;
    font-style: italic;
    font-size: 1rem;
    margin: 2px 0;
}

.book-info .genre {
    color: #666;
    font-style: normal;
    font-size: 0.9rem;
    margin-top: 5px;
}

.carousel-control {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(79, 43, 38, 0.9);
    color: white;
    border: none;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 10;
    font-size: 1.3rem;
}

.carousel-control:hover {
    background: #4f2b26;
    transform: translateY(-50%) scale(1.1);
}

.carousel-control.prev {
    left: -25px;
}

.carousel-control.next {
    right: -25px;
}

.carousel-indicators {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
}

.indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #d6b98c;
    cursor: pointer;
    transition: all 0.3s ease;
}

.indicator.active {
    background: #4f2b26;
    transform: scale(1.2);
}

.biografia-container {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin: 20px 0;
    border-left: 4px solid #4f2b26;
}

.biografia-text {
    font-size: 1rem;
    line-height: 1.6;
    color: #555;
    text-align: left;
    margin: 0;
}

@media (max-width: 768px) {
    .conta-container {
        max-width: 95%;
        margin: 80px auto 30px auto;
        padding: 20px;
    }
    
    .conta-content {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .user-info-column,
    .favorite-books-column {
        padding: 20px;
    }
    
    .conta-container h1 {
        font-size: 2rem;
        margin-bottom: 30px;
    }
    
    .avatar-img {
        width: 100px;
        height: 100px;
    }
    
    .carousel-item {
        flex: 0 0 100%;
    }
    
    .carousel-control.prev {
        left: 10px;
    }
    
    .carousel-control.next {
        right: 10px;
    }
    
    .botoes {
        gap: 12px;
    }
    
    .btn {
        padding: 12px 20px;
        font-size: 1rem;
    }
}

.resenhas {
    background: #f9f5f0; /* Fundo suave, alinhado ao resto */
    border-radius: 15px;
    padding: 30px;
    margin: 20px auto;
    max-width: 900px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    color: #4f2b26; /* Marrom escuro para títulos */
    font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
    max-height: 400px; /* altura fixa para limitar e ativar a rolagem */
    overflow-y: auto;  /* barra de rolagem vertical */
}

.resenha {
    display: block;
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    text-decoration: none;
    color: inherit;
    transition: box-shadow 0.3s ease;
}

.resenha:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.resenha h3 {
    margin: 0 0 10px;
    font-weight: 600;
    font-size: 1.2rem;
    color: #4f2b26;
}

.resenha p {
    margin: 0;
    color: #333;
    font-size: 0.9rem;
}

.resenha p em {
    color: #8b5a3c;
}
</style>
</head>
<body>
<header>
<div class="logo">
<a href="homepage_cliente.php">
<img src="img/logo tcc.png" alt="Logo de um gato fofo">
</a>
<h1>CatBook</h1>
</div>
<form class="navbar-search" action="buscar.php" method="get">
<input type="text" name="q" placeholder="Buscar livros, autores...">
<button type="submit">Buscar</button>
</form>
<input type="checkbox" id="nav-toggle" class="nav-toggle" />
<label for="nav-toggle" class="nav-toggle-label">
<span></span>
<span></span>
<span></span>
</label>
<nav>
<a href="conta.php" title="Minha Conta" style="padding:0 8px;">
<img src="<?php echo htmlspecialchars($avatar); ?>" alt="Conta" style="width:32px; height:32px; border-radius:50%; vertical-align:middle;">
</a>
<span style="color:white; font-size:0.95em; margin-right:8px;">
<?php echo htmlspecialchars($nome); ?>
</span>
<a href="logout.php">Sair</a>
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

<div class="conta-container">
<h1>Minha Conta</h1>

<div class="conta-content">
    <!-- Coluna de Informações do Usuário -->
    <div class="user-info-column">
        <div class="avatar-section">
            <img src="<?php echo htmlspecialchars($avatar); ?>" alt="Avatar do Usuário" class="avatar-img">
            <div class="user-name"><?php echo htmlspecialchars($nome); ?></div>
            <div class="user-role">Cliente</div>
        </div>
        
        <ul class="info-list">
            <li>
                <span class="info-label">Email</span>
                <span class="info-value"><?php echo htmlspecialchars($email); ?></span>
            </li>
            <li>
                <span class="info-label">Cidade</span>
                <span class="info-value"><?php echo !empty($cidade) ? htmlspecialchars($cidade) : '<span class="empty-field">Não informada</span>'; ?></span>
            </li>
            <li>
                <span class="info-label">Data de Nascimento</span>
                <span class="info-value"><?php echo !empty($datanasc) ? htmlspecialchars($datanasc) : '<span class="empty-field">Não informada</span>'; ?></span>
            </li>
            <?php if (!empty($instagram)): ?>
            <li>
                <span class="info-label">Instagram</span>
                <span class="info-value"><?php echo htmlspecialchars($instagram); ?></span>
            </li>
            <?php endif; ?>
        </ul>

        <?php if (!empty($biografia)): ?>
        <div class="biografia-container">
            <div class="info-label" style="margin-bottom: 10px;">Biografia</div>
            <div class="biografia-text"><?php echo nl2br(htmlspecialchars($biografia)); ?></div>
        </div>
        <?php endif; ?>

        <div class="botoes">
            <a href="editar_cliente.php" class="btn btn-editar">Editar Perfil</a>
            <a href="homepage_cliente.php" class="btn">Página Inicial</a>
            <a href="configuracao_cli.php" class="btn btn-config">Configurações</a>
            <a href="logout.php" class="btn btn-sair">Sair</a>
            <!-- Novo: formulário para excluir conta -->
            <form method="post" onsubmit="return confirm('Você tem certeza que deseja excluir sua conta? Esta ação é irreversível.');" style="margin-top:8px;">
                <input type="hidden" name="delete_account" value="1">
                <button type="submit" class="btn" style="background:#b71c1c; margin-top:8px;">Excluir Conta</button>
            </form>
            <?php if (!empty($erroExclusao)): ?>
                <div style="color:#b71c1c; margin-top:8px;"><?php echo htmlspecialchars($erroExclusao); ?></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Coluna de Livros Favoritos com Carrossel -->
    <div class="favorite-books-column">
        <h2>Meus Livros Favoritos</h2>
        <?php if ($favoritosSchemaIssue): ?>
        <div style="background:#fff6e6;border:1px solid #ffd8a8;padding:12px;margin-bottom:12px;border-radius:8px;color:#6a3f2b;">
            <strong>Atenção:</strong> Sua tabela de favoritos (livrosfavoritos) existe, mas não contém referência aos livros (coluna <code>id_livro</code>).
            Por isso os livros não aparecem aqui. Para corrigir (execute como administrador no banco de dados), adicione a coluna, por exemplo:
            <pre style="background:#fff;padding:8px;border-radius:6px;margin-top:8px;">ALTER TABLE livrosfavoritos ADD COLUMN id_livro INT(11) NULL AFTER id_cliente;</pre>
        </div>
        <?php endif; ?>

          <div class="favorite-books-column-2">
        <h2>Meus Livros Favoritos</h2>

        <div class="carousel-container">
            <div class="carousel">
                <div class="carousel-inner">
                    <?php if (count($livrosFavoritos) > 0): ?>
                        <?php foreach ($livrosFavoritos as $livro): 
    $link = 'pagina_do_livro.php?livro=' . urlencode($livro['li_titulo']);
?>
                            <div class="carousel-item">
                                <a href="<?php echo $link; ?>" style="text-decoration:none;color:inherit;">
                                    <div class="book-cover">
                                        <?php if (!empty($livro['li_capa'])): ?>
                                            <img src="<?php echo htmlspecialchars($livro['li_capa']); ?>" alt="<?php echo htmlspecialchars($livro['li_titulo']); ?>" style="width:100%; height:100%; object-fit:cover;">
                                        <?php else: ?>
                                            <i class="fas fa-book" style="font-size:3rem;"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="book-info">
                                        <h4><?php echo htmlspecialchars($livro['li_titulo']); ?></h4>
                                        <p><?php echo htmlspecialchars($livro['li_autor']); ?></p>
                                    </div>
                                </a>
                                <div style="padding:8px 20px;">
                                    <button class="btn desfavoritar-btn" data-livro-id="<?php echo $livro['id_livro']; ?>"> 💔 </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Você ainda não adicionou livros aos favoritos.</p>
                    <?php endif; ?>
                </div>
            </div>

            <button class="carousel-control prev">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="carousel-control next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        
        <div class="carousel-indicators">
            <div class="carousel-indicators">
                <?php for ($i = 0; $i < $numBolinhas; $i++) : ?>
                    <span class="indicator <?php echo ($i === 0) ? 'active' : ''; ?>"></span>
                <?php endfor; ?>
            </div>
            </div>
    </div>


         
<section class="resenhas">
    <h2>Minhas Resenhas</h2>
    <?php
    try {
        // Busca somente as avaliações do usuário logado
        $sql = "SELECT a.av_comentario AS texto,
                       l.li_titulo AS titulo,
                       l.id_livro AS livro_id,
                       a.av_data_avaliacao AS data
                FROM avaliacoes a
                JOIN livros l ON a.id_livro = l.id_livro
                WHERE a.id_cliente = :id_cliente
                ORDER BY a.av_data_avaliacao DESC";
        $stmt = $conexao->prepare($sql);
        $stmt->execute([':id_cliente' => $id_cliente]);
        $resenhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($resenhas && count($resenhas) > 0) {
            foreach($resenhas as $row) {
                $tituloUrl = urlencode($row['titulo']);
                $texto = isset($row['texto']) && trim($row['texto']) !== '' ? htmlspecialchars($row['texto']) : '<em>Sem resenha cadastrada.</em>';
                $data = isset($row['data']) ? (new DateTime($row['data']))->format('d/m/Y H:i') : '';
                echo '<a href="pagina_do_livro.php?livro=' . $tituloUrl . '" class="resenha">';
                echo '<h3>' . htmlspecialchars($row['titulo']) . ' <small style="font-weight:400;color:#666;">' . $data . '</small></h3>';
                echo '<p>' . $texto . '</p>';
                echo '</a>';
            }
        } else {
            echo '<p>Você ainda não publicou resenhas.</p>';
        }
    } catch (PDOException $e) {
        echo '<p>Erro ao carregar as resenhas: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    ?>
</section>
</div>        
</div>


<footer>
<p>&copy; 2025 CatBook. Todos os direitos reservados.</p>
</footer>    
            

</div>

<footer style="margin-top:40px; text-align:center; padding: 20px;">
<p>&copy; 2025 CatBook. Todos os direitos reservados.</p>
</footer>

<script>
// Carrossel de livros
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.querySelector('.carousel-inner');
    const items = document.querySelectorAll('.carousel-item');
    const indicators = document.querySelectorAll('.indicator');
    const prevBtn = document.querySelector('.carousel-control.prev');
    const nextBtn = document.querySelector('.carousel-control.next');
    
    let currentIndex = 0;
    const itemsPerView = 2; // Mostra 2 livros por vez
    const itemWidth = items[0].clientWidth + 20; // Largura do item + gap
    
    // Atualiza o carrossel
    function updateCarousel() {
        carousel.style.transform = `translateX(-${currentIndex * itemWidth}px)`;
        
        // Atualizar indicadores
        const activeIndicator = Math.floor(currentIndex / itemsPerView);
        indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', index === activeIndicator);
        });
    }
    
    // Avança para o próximo item
    nextBtn.addEventListener('click', function() {
        if (currentIndex < items.length - itemsPerView) {
            currentIndex += itemsPerView;
            updateCarousel();
        }
    });
    
    // Voltar para o item anterior
    prevBtn.addEventListener('click', function() {
        if (currentIndex > 0) {
            currentIndex -= itemsPerView;
            updateCarousel();
        }
    });
    
    // Clique nos indicadores
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', function() {
            currentIndex = index * itemsPerView;
            updateCarousel();
        });
    });

    // Inicializar carrossel
    updateCarousel();
});

//Botão Favorito do Livro
document.querySelectorAll('.desfavoritar-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const livroId = this.getAttribute('data-livro-id');
    fetch('favorito.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'id_livro=' + encodeURIComponent(livroId) + '&acao=remover'
    })
    .then(response => response.json())
    .then(data => {
      if(data.success) {
        alert('Livro removido dos favoritos');
        // Opcional: remover o item do DOM para atualização dinâmica
        this.closest('.carousel-item').remove();
      } else {
        alert('Erro ao remover favorito: ' + data.message);
      }
    });
  });
});

</script>

<script src="js/tema.js"></script>
<script src="js/acessibilidade.js"></script>
</body>
</html>