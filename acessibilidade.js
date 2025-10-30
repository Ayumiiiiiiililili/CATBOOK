// --- VARIÁVEIS DE ESTADO GLOBAIS ---
let fonteGrandeAtiva = false;
let contrasteAtivo = false;
let leituraHoverAtiva = false;
let vozFeminina;
let falaTimeout; // <-- NOVA: Variável para controlar nosso temporizador

// --- FUNÇÕES DO MENU E PREFERÊNCIAS ---
function toggleMenu() {
    const menu = document.getElementById('menuAcessibilidade');
    menu.classList.toggle('active');
}

function aumentarFonte() {
    fonteGrandeAtiva = !fonteGrandeAtiva;
    document.body.classList.toggle('fonte-grande', fonteGrandeAtiva);
    localStorage.setItem('fonteGrande', fonteGrandeAtiva ? 'sim' : 'nao');
}

function alternarContraste() {
    contrasteAtivo = !contrasteAtivo;
    document.body.classList.toggle('alto-contraste', contrasteAtivo);
    localStorage.setItem('altoContraste', contrasteAtivo ? 'sim' : 'nao');
}

// --- LÓGICA DA LEITURA AO PASSAR O MOUSE (NOVA ABORDAGEM) ---

function toggleLeituraHover() {
    leituraHoverAtiva = !leituraHoverAtiva;
    const btn = document.getElementById('btnLeituraHover');

    if (leituraHoverAtiva) {
        // "Acorda" a API de voz no primeiro clique para ativar
        speechSynthesis.speak(new SpeechSynthesisUtterance(''));

        // Adiciona o "escutador" de mouseover
        document.body.addEventListener('mouseover', gerenciarLeitura);
        btn.textContent = '🔊 Desativar Leitura ao Mouse';
        btn.style.backgroundColor = '#a5d6a7';
    } else {
        // Remove o "escutador" e para qualquer fala pendente
        document.body.removeEventListener('mouseover', gerenciarLeitura);
        speechSynthesis.cancel();
        clearTimeout(falaTimeout); // Limpa nosso temporizador
        btn.textContent = '🔊 Ativar Leitura ao Mouse';
        btn.style.backgroundColor = '';
    }
}

// Nova função que gerencia a fila de leitura
function gerenciarLeitura(event) {
    // 1. Para qualquer fala que esteja acontecendo ou agendada
    speechSynthesis.cancel();
    clearTimeout(falaTimeout);

    // 2. Pega o elemento alvo
    const elemento = event.target;
    const tagsValidas = ['P', 'H1', 'H2', 'H3', 'H4', 'H5', 'H6', 'A', 'LI', 'SPAN', 'BUTTON'];

    // 3. Verifica se é um elemento que queremos ler
    if (tagsValidas.includes(elemento.tagName)) {
        const textoParaLer = elemento.innerText;

        if (textoParaLer && textoParaLer.trim() !== '') {
            // 4. Agenda a leitura para daqui a 150ms
            falaTimeout = setTimeout(() => {
                const fala = new SpeechSynthesisUtterance(textoParaLer);
                fala.lang = 'pt-BR';
                fala.voice = vozFeminina;
                fala.rate = 1.2;
                speechSynthesis.speak(fala);
            }, 150); // Atraso de 150 milissegundos
        }
    }
}

// --- INICIALIZAÇÃO E CARREGAMENTO DE PREFERÊNCIAS ---

function carregarVozFeminina() {
    const vozes = speechSynthesis.getVoices();
    vozFeminina = vozes.find(voz =>
        voz.lang === 'pt-BR' &&
        (voz.name.toLowerCase().includes('luciana') || voz.name.toLowerCase().includes('google português do brasil'))
    );
    if (!vozFeminina) {
        vozFeminina = vozes.find(voz => voz.lang === 'pt-BR');
    }
}

if (speechSynthesis.onvoiceschanged !== undefined) {
    speechSynthesis.onvoiceschanged = carregarVozFeminina;
}

document.addEventListener('DOMContentLoaded', () => {
    carregarVozFeminina(); // Tenta carregar as vozes assim que o DOM estiver pronto

    if (localStorage.getItem('fonteGrande') === 'sim') {
        fonteGrandeAtiva = true;
        document.body.classList.add('fonte-grande');
    }
    if (localStorage.getItem('altoContraste') === 'sim') {
        contrasteAtivo = true;
        document.body.classList.add('alto-contraste');
    }
});
