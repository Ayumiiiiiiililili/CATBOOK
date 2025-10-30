<?php
session_start();
require_once 'conexao.php';

$id_cliente = $_SESSION['id_cliente'] ?? null;
$livrosFavoritos = [];

if ($id_cliente) {
    $sql = "SELECT l.id_livro, l.li_titulo, l.li_autor
            FROM livros l
            INNER JOIN favoritos f ON l.id_livro = f.id_livro
            WHERE f.id_cliente = :id_cliente";
    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(':id_cliente', $id_cliente, PDO::PARAM_INT);
    $stmt->execute();
    $livrosFavoritos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CatBook - Minha Conta</title>
  <link rel="stylesheet" href="css/minha_conta.css" />
</head>
<body>

  <!-- HEADER -->
  <header>
    <div class="logo">
      <img src="logo.png" alt="Logo CatBook" />
      <h1>CatBook</h1>
    </div>

    <div class="navbar-search">
      <input type="text" placeholder="Buscar..." />
      <button>🔍</button>
    </div>

    <input type="checkbox" id="nav-toggle" class="nav-toggle" />
    <label for="nav-toggle" class="nav-toggle-label">
      <span></span>
      <span></span>
      <span></span>
    </label>

    <nav>
      <a href="homepage.php">Home</a>
      <a href="perfil.php">Perfil</a>
      <a href="jornal.php">Jornal</a>
      <a href="resenhas.php">Resenhas</a>
      <a href="favoritos.php">Favoritos</a>
    </nav>
  </header>

  <!-- CONTEÚDO -->
  <main>
    <div class="account-container">
      <h2>Minha Conta</h2>

      <div class="account-content">
        <div class="user-info-column">
          <div class="account-info">
            <div class="avatar">
              <img src="" alt="Avatar do usuário" />
              <button class="change-avatar-btn">Alterar Foto</button>
            </div>

            <div class="user-details">
              <div class="input-group">
                <label for="nickname">Nickname:</label>
                <input type="text" id="nickname" placeholder="SeuNickname" value="GatoLeitor" />
              </div>

              <div class="input-group">
                <label for="email">Email:</label>
                <input type="email" id="email" placeholder="algo@gmail.com" value="gatoleitor@email.com" />
              </div>

              <div class="input-group">
                <label for="bio">Bio:</label>
                <textarea id="bio" rows="4" placeholder="Escreva algo sobre você...">Amante de livros, especialmente ficção científica e fantasia. Adoro compartilhar minhas leituras no CatBook!</textarea>
              </div>
            </div>
          </div>

          <!-- Botões -->
          <div class="account-actions">
            <button class="save-btn">Salvar Alterações</button>
            <button class="delete-btn">Excluir Conta</button>
          </div>
        </div>

        <!-- Livros favoritos -->
        <div class="favorite-books-column">
          <h3>Meus Livros Favoritos</h3>

          <div class="carousel-inner">
            <?php if (count($livrosFavoritos) > 0): ?>
              <?php foreach ($livrosFavoritos as $livro): ?>
                <div class="carousel-item">
                  <div class="book-cover">
                    <img src="img/livro_<?php echo strtolower(preg_replace('/[^a-z0-9]/i', '_', $livro['li_titulo'])); ?>.jpg" alt="<?php echo htmlspecialchars($livro['li_titulo']); ?>" style="width:100%; height:100%; object-fit:cover;" />
                  </div>
                  <div class="book-info">
                    <h4><?php echo htmlspecialchars($livro['li_titulo']); ?></h4>
                    <p><?php echo htmlspecialchars($livro['li_autor'] ?? ''); ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p>Você ainda não adicionou livros aos favoritos.</p>
            <?php endif; ?>
          </div>

          <button class="carousel-control prev">
            <i class="fas fa-chevron-left"></i>
          </button>
          <button class="carousel-control next">
            <i class="fas fa-chevron-right"></i>
          </button>

          <div class="carousel-indicators">
            <span class="indicator active"></span>
            <span class="indicator"></span>
            <span class="indicator"></span>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <footer>
    <p>&copy; 2025 CatBook - Todos os direitos reservados</p>
  </footer>

  <script>
    //carrosel de livros
    document.addEventListener('DOMContentLoaded', function () {
      const carousel = document.querySelector('.carousel-inner');
      const items = document.querySelectorAll('.carousel-item');
      const indicators = document.querySelectorAll('.indicator');
      const prevBtn = document.querySelector('.carousel-control.prev');
      const nextBtn = document.querySelector('.carousel-control.next');

      let currentIndex = 0;
      const itemWidth = items[0] ? items[0].clientWidth + 24 : 0; // Largura do item + margem

      // atualiza o carrossel
      function updateCarousel() {
        carousel.style.transform = `translateX(-${currentIndex * itemWidth}px)`;

        // Atualizar indicadores
        indicators.forEach((indicator, index) => {
          indicator.classList.toggle('active', index === currentIndex);
        });
      }

      // Avança para o próximo item
      nextBtn?.addEventListener('click', function () {
        if (currentIndex < items.length - 1) {
          currentIndex++;
          updateCarousel();
        }
      });

      // Voltar para o item anterior
      prevBtn?.addEventListener('click', function () {
        if (currentIndex > 0) {
          currentIndex--;
          updateCarousel();
        }
      });

      // setinhas
      indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', function () {
          currentIndex = index;
          updateCarousel();
        });
      });

      updateCarousel();
    });
  </script>
</body>
</html>
