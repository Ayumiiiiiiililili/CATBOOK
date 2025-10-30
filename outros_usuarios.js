const seguirBtn = document.getElementById('seguir-btn');

seguirBtn.addEventListener('click', () => {
  const vaiSeguir = seguirBtn.textContent.trim() === 'SEGUINDO';

  seguirBtn.textContent = vaiSeguir ? 'SEGUIR' : 'SEGUINDO';

  if (vaiSeguir) {
    criarPatinhas(seguirBtn, 6);
  }

  seguirBtn.classList.add('shake');
  setTimeout(() => {
    seguirBtn.classList.remove('shake');
  }, 400);
});


//carrossel
  const carrossel = document.querySelector('.carrossel');
  const btnPrev = document.querySelector('.btn-prev');
  const btnNext = document.querySelector('.btn-next');

  if (carrossel && btnPrev && btnNext) {
    const itemWidth = carrossel.querySelector('.livro').offsetWidth + 15; // largura + gap

    btnNext.addEventListener('click', () => {
      carrossel.scrollBy({ left: itemWidth, behavior: 'smooth' });
    });

    btnPrev.addEventListener('click', () => {
      carrossel.scrollBy({ left: -itemWidth, behavior: 'smooth' });
    });
  }
  
//carrossel esconde as setas de rolagem caso não tenha livros suficientes.
function atualizarSetasCarrossel() {
  const carrossel = document.querySelector('.carrossel');
  const btnPrev = document.querySelector('.btn-prev');
  const btnNext = document.querySelector('.btn-next');

  if (!carrossel || !btnPrev || !btnNext) return;

  const larguraVisivel = carrossel.offsetWidth;
  let larguraTotal = 0;

  
  carrossel.querySelectorAll('.livro').forEach((livro) => {
    const estilo = getComputedStyle(livro);
    const larguraLivro = livro.offsetWidth + parseFloat(estilo.marginLeft) + parseFloat(estilo.marginRight);
    larguraTotal += larguraLivro;
  });

  
  if (larguraTotal <= larguraVisivel) {
    btnPrev.style.display = 'none';
    btnNext.style.display = 'none';
  } else {
    btnPrev.style.display = 'inline-block';
    btnNext.style.display = 'inline-block';
  }
}

window.addEventListener('load', atualizarSetasCarrossel);
window.addEventListener('resize', atualizarSetasCarrossel);

//bt denunciar alerta
const btnDenunciar = document.querySelector('.btn-denunciar');

btnDenunciar.addEventListener('click', (event) => {
  const confirmar = confirm('Deseja mesmo denunciar esta conta?');
  if (confirmar) {
    // Usuário clicou em "Sim"
    alert('Conta denunciada com sucesso!'); // ou execute ação real aqui
  } else {
    // Usuário clicou em "Não"
    // Pode deixar vazio pois o confirm cancela automaticamente
  }
});