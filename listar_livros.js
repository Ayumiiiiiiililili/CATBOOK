<?php
session_start();
$nomeUsuario = '';
if (isset($_SESSION['cli_nome'])) {
    $nomeUsuario = $_SESSION['cli_nome'];
} elseif (isset($_SESSION['au_nome'])) {
    $nomeUsuario = $_SESSION['au_nome'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Página do Livro</title>
  <link rel="stylesheet" href="css/pagina_do_livro.css" />
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
</head>
<body>
  <!-- Cabeçalho do site -->
  <header>
    <div class="logo">
      <img src="img/logo tcc.png" alt="Logo de um gato fofo" />
      <h1>CatBook</h1>
    </div>
    <nav>
      <a href="login.html">Entrar</a>
      <a href="resenhas.html">Resenhas</a>
      <a href="#">Categorias</a>
      <a href="sobre.html">Sobre</a>
      <a href="contato.html">Contato</a>
    </nav>
  </header>

  <div class="container">
    <!-- Seção de informações do livro -->
    <div class="livro-header">
      <div class="livro-imagem-com-info">
        <img id="livro-capa" src="" alt="Capa do livro" />
        <div class="autor-faixa-etaria">
          <br>
          <p id="livro-autor"><strong>Autor:</strong></p>
          <p id="livro-faixa"><strong>Faixa etária:</strong></p>
        </div>
      </div>
      <div class="livro-conteudo">
        <h1 id="nome-livro"></h1>
        <div class="section">
          <strong>Sobre o livro:</strong>
          <p id="livro-sobre"></p>
        </div>
        <div class="section">
          <strong>Outras observações:</strong>
          <ul id="livro-observacoes"></ul>
        </div>
      </div>
    </div>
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
  </div>

  <footer>
    <p>&copy; 2025 CatBook. Todos os direitos reservados.</p>
  </footer>
  <script src="js/pagina_do_livro.js"></script>
  <script src="js/tema.js"></script>
  <script>
    // Nome do usuário logado disponível para o JS
    var nomeUsuarioLogado = <?php echo json_encode($nomeUsuario); ?>;
  </script>
  <script>
// ===================== DADOS MOCKADOS PARA EXEMPLO =====================
// Objeto com informações de alguns livros para exibição estática
const livros = {
  'O Sol é para Todos': {
    capa: 'img/livro_o_sol.jfif',
    autor: 'Harper Lee',
    faixa: 'A partir de 12 anos',
    sobre: 'Um clássico da literatura americana...',
    observacoes: [
      'Vencedor do Prêmio Pulitzer.',
      'Aborda temas de justiça e preconceito.'
    ]
  },
  'Entrevista com o Vampiro': {
    capa: '',
    autor: 'Anne Rice',
    faixa: 'A partir de 12 anos',
    sobre: 'É um romance gótico que explora a vida de um vampiro...',
    observacoes: [
      'Explora temas de imortalidade e solidão.',
      'Considerado um clássico do gênero gótico.'
    ]
  },
  '1984': {
    capa: 'img/livro_1984.jfif',
    autor: 'George Orwell',
    faixa: 'A partir de 14 anos',
    sobre: 'Uma distopia sobre vigilância e liberdade...',
    observacoes: [
      'Obra-prima da ficção política.',
      'Termo "Big Brother" popularizado.'
    ]
  },
  'A Menina que Roubava Livros': {
    capa: 'img/livro_a_menina_que_roubava_livros.jfif',
    autor: 'Markus Zusak',
    faixa: 'A partir de 12 anos',
    sobre: 'A história de Liesel durante a Segunda Guerra Mundial...',
    observacoes: [
      'Best-seller internacional.',
      'Narrado pela Morte.'
    ]
  }
};

// Função para obter o nome do livro da URL
function getLivro() {
  const params = new URLSearchParams(window.location.search);
  return params.get('livro') || 'Livro desconhecido';
}

// Preenche as informações do livro na página
function preencherLivro() {
  const livroNome = getLivro();
  document.getElementById('nome-livro').textContent = livroNome;
  if (livros[livroNome]) {
    document.getElementById('livro-capa').src = livros[livroNome].capa;
    document.getElementById('livro-autor').innerHTML = '<strong>Autor:</strong> ' + livros[livroNome].autor;
    document.getElementById('livro-faixa').innerHTML = '<strong>Faixa etária:</strong> ' + livros[livroNome].faixa;
    document.getElementById('livro-sobre').textContent = livros[livroNome].sobre;
    const obs = livros[livroNome].observacoes.map(o => `<li>${o}</li>`).join('');
    document.getElementById('livro-observacoes').innerHTML = obs;
  } else {
    // Se não for um livro mockado, limpa os campos
    document.getElementById('livro-capa').src = '';
    document.getElementById('livro-autor').innerHTML = '';
    document.getElementById('livro-faixa').innerHTML = '';
    document.getElementById('livro-sobre').textContent = '';
    document.getElementById('livro-observacoes').innerHTML = '';
  }
}
preencherLivro();

// ===================== AVALIAÇÕES =====================
// Envia avaliação via AJAX para o PHP
function enviarAvaliacao(e) {
  e.preventDefault();
  const comentario = document.getElementById('texto').value;
  const nota = document.getElementById('nota').value;
  const livro = getLivro();
  fetch('avaliacoes.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      usuario: nomeUsuarioLogado || 'Visitante',
      livro: livro,
      nota: nota,
      comentario: comentario
    })
  })
  .then(r => r.json())
  .then(resp => {
    if (resp.status === 'ok') {
      carregarAvaliacoes();
      document.getElementById('texto').value = '';
    } else {
      alert('Erro ao enviar avaliação: ' + (resp.msg || ''));
    }
  })
  .catch(() => alert('Erro ao conectar ao servidor.'));
}
document.getElementById('form-comentario').addEventListener('submit', enviarAvaliacao);

// Carrega avaliações do livro via AJAX
function carregarAvaliacoes() {
  const livro = getLivro();
  fetch('avaliacoes.php?livro=' + encodeURIComponent(livro))
    .then(r => r.json())
    .then(avaliacoes => {
      const lista = document.getElementById('lista-avaliacoes');
      lista.innerHTML = '';
      if (avaliacoes.length === 0) {
        lista.innerHTML = '<li>Seja o primeiro a comentar!</li>';
      } else {
        avaliacoes.forEach(av => {
          const li = document.createElement('li');
          li.innerHTML = `<strong>${av.usuario}</strong> (${av.data}) - Nota: ${av.nota}<br>${av.comentario}`;
          lista.appendChild(li);
        });
      }
    })
    .catch(() => {
      document.getElementById('lista-avaliacoes').innerHTML = '<li>Erro ao carregar avaliações.</li>';
    });
}
carregarAvaliacoes();
</script>
<script>
// Função para renderizar livros (exemplo)
function renderizarLivros(livros) {
    const container = document.getElementById('livros-lista');
    container.innerHTML = '';
    livros.forEach(livro => {
        // Cria o link para pagina_do_livro.php
        const a = document.createElement('a');
        a.href = 'pagina_do_livro.php?livro=' + encodeURIComponent(livro.li_titulo);
        a.className = 'livro-link';
        a.textContent = livro.li_titulo;
        container.appendChild(a);
        // Adicione outros elementos conforme necessário (imagem, autor, etc)
    });
}

// Exemplo de uso com fetch (AJAX):
// fetch('listar_livros.php')
//   .then(r => r.json())
//   .then(livros => renderizarLivros(livros));
</script>
</body>
</html>