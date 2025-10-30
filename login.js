document.getElementById('toggleSenha').addEventListener('click', function() {
    const senhaInput = document.getElementById('senha');
    const icone = document.getElementById('iconeSenha');
    if (senhaInput.type === 'password') {
        senhaInput.type = 'text';
        icone.src = 'img/gato mascara-login.png'; // olho aberto
    } else {
        senhaInput.type = 'password';
        icone.src = 'img/gato mascara-login2.png'; // olho fechado
    }
});