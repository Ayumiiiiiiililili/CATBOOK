// Aplica o tema escuro imediatamente ao carregar o JS, se estiver salvo no localStorage
if (localStorage.getItem('tema') === 'escuro') {
  document.documentElement.classList.add('dark');
  document.body.classList.add('dark');
}

// Aguarda o DOM para manipular o botão de alternância de tema
document.addEventListener('DOMContentLoaded', function () {
  const modo = document.getElementById('modo');
  const body = document.body;
  const html = document.documentElement;
  const indicador = modo ? modo.querySelector('.indicador') : null;

  // Sincroniza o botão e o indicador com o tema salvo
  const isDark = localStorage.getItem('tema') === 'escuro';
  if (modo) {
    if (isDark) {
      modo.classList.add('dark');
      if (indicador) indicador.style.left = '20px';
    } else {
      modo.classList.remove('dark');
      if (indicador) indicador.style.left = '0px';
    }

    // Evento de clique para alternar o tema
    modo.addEventListener('click', function () {
      modo.classList.toggle('dark');
      body.classList.toggle('dark');
      html.classList.toggle('dark');

      // Animação do indicador do botão
      if (indicador) {
        if (modo.classList.contains('dark')) {
          indicador.style.left = '20px';
        } else {
          indicador.style.left = '0px';
        }
      }

      // Salva o tema atual no localStorage
      if (body.classList.contains('dark')) {
        localStorage.setItem('tema', 'escuro');
      } else {
        localStorage.setItem('tema', 'claro');
      }
    });
  }
});