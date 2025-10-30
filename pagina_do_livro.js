// Função SUPER SIMPLES para enviar comentário
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form-comentario');
    if (!form) return;

    // determina id do livro (usa window.livroId definida pelo PHP como prioridade)
    let bookId = (typeof window.livroId !== 'undefined' && window.livroId) ? window.livroId : null;
    if (!bookId) {
        const btn = document.getElementById('btn-favorito');
        if (btn) bookId = btn.getAttribute('data-livro-id');
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // obtém id do livro (usar bookId calculado acima)
        const livroIdLocal = bookId || (document.getElementById('btn-favorito') ? document.getElementById('btn-favorito').getAttribute('data-livro-id') : null);

        if (!livroIdLocal) {
            alert('Livro não identificado.');
            return;
        }

        const nota = document.getElementById('nota').value;
        const comentario = document.getElementById('texto').value;

        // Verifica se está logado
        if (!usuarioLogadoId) {
            alert('⚠️ Faça login para comentar!');
            return;
        }

        if (!comentario.trim()) {
            alert('📝 Escreva um comentário!');
            return;
        }

        console.log('Enviando comentário para livro id:', livroIdLocal);

        // Envia para o servidor (esperando avaliacoes.php aceitar livro_id)
        fetch('avaliacoes.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                livro_id: livroIdLocal,
                nota: nota,
                comentario: comentario
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Resposta do servidor:', data);
            if (data.status === 'ok') {
                alert('✅ Comentário salvo com sucesso!');
                document.getElementById('texto').value = '';
                carregarComentarios(livroIdLocal); // Recarrega a lista
            } else {
                alert('❌ Erro: ' + (data.msg || 'Erro desconhecido'));
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('❌ Erro ao enviar comentário');
        });
    });

    // carregar comentários inicial (se tivermos bookId)
    if (bookId) {
        carregarComentarios(bookId);
    }
});

// Função para carregar comentários (aceita id numérico)
function carregarComentarios(id) {
    const livro = id || (typeof window.livroId !== 'undefined' && window.livroId ? window.livroId : (document.getElementById('btn-favorito') ? document.getElementById('btn-favorito').getAttribute('data-livro-id') : null));
    if (!livro) return;

    fetch('avaliacoes.php?livro_id=' + encodeURIComponent(livro))
        .then(response => response.json())
        .then(comentarios => {
            const lista = document.getElementById('lista-avaliacoes');
            if(!lista) return;
            lista.innerHTML = '';

            if (!Array.isArray(comentarios) || comentarios.length === 0) {
                lista.innerHTML = '<li>📚 Nenhum comentário ainda. Seja o primeiro a comentar!</li>';
            } else {
                comentarios.forEach(comentario => {
                    const li = document.createElement('li');
                    li.style.padding = '10px';
                    li.style.borderBottom = '1px solid #eee';
                    // render com link para perfil (usuário pode acessar perfil.php?user_id=)
                    const usuarioNome = comentario.usuario || 'Usuário';
                    const usuarioId = comentario.usuario_id || comentario.usuario_id === 0 ? comentario.usuario_id : null;
                    const usuarioHtml = usuarioId ? `<a href="perfil.php?user_id=${encodeURIComponent(usuarioId)}" style="font-weight:600;color:#333;text-decoration:none;">👤 ${usuarioNome}</a>` : `<strong>👤 ${usuarioNome}</strong>`;
                    li.innerHTML = `
                        ${usuarioHtml} 
                        <small style="margin-left:10px;color:#777;">📅 ${comentario.data}</small>
                        <br>⭐ Nota: ${comentario.nota}/5
                        <br>💬 ${comentario.comentario}
                    `;
                    lista.appendChild(li);
                });
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            const lista = document.getElementById('lista-avaliacoes');
            if (lista) lista.innerHTML = '<li>❌ Erro ao carregar comentários</li>';
        });
}