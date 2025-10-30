// Abrir modal ao clicar no avatar principal
    document.getElementById('avatarPrincipal').addEventListener('click', function() {
        document.getElementById('modalImg').style.display = 'block';
    });

    // Fechar modal
    document.getElementById('closeModal').onclick = function() {
        document.getElementById('modalImg').style.display = 'none';
    };

    // Troca o avatar principal ao clicar em um dos ícones
    document.querySelectorAll('.avatar-circle img').forEach(function(img) {
        img.addEventListener('click', function() {
            document.getElementById('avatarPrincipal').src = this.src;
            document.getElementById('modalImg').style.display = 'none';
        });
    });

    // Troca o avatar principal ao escolher uma imagem do dispositivo
    document.getElementById('avatarInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPrincipal').src = e.target.result;
                document.getElementById('modalImg').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });

    // Alterna visualização da senha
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

    // --- Nova adição: máscara e limite para campo CPF (aplica em cadastro e edição) ---
    (function(){
      function onlyDigits(s){ return (s || '').replace(/\D/g,''); }

      function formatCPF(v){
        v = onlyDigits(v).slice(0,11); // garante máximo 11 dígitos
        if (v.length <= 3) return v;
        if (v.length <= 6) return v.replace(/(\d{3})(\d+)/, '$1.$2');
        if (v.length <= 9) return v.replace(/(\d{3})(\d{3})(\d+)/, '$1.$2.$3');
        return v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
      }

      document.addEventListener('DOMContentLoaded', function(){
        var cpfInputs = document.querySelectorAll('input[name="cpf"], input#cpf');
        cpfInputs.forEach(function(input){
          // garante maxlength compatível
          input.setAttribute('maxlength', 14);

          // impede teclas não numéricas (permitindo backspace, setas, ctrl)
          input.addEventListener('keydown', function(e){
            var allowed = [8,9,13,16,17,18,20,27,35,36,37,38,39,40,46]; // backspace, tab, enter, ctrl, arrows, delete, home/end
            if (allowed.indexOf(e.keyCode) !== -1) return;
            // permite ctrl/cmd combos
            if (e.ctrlKey || e.metaKey) return;
            // números
            if ((e.keyCode >= 48 && e.keyCode <= 57) || (e.keyCode >= 96 && e.keyCode <= 105)) return;
            e.preventDefault();
          });

          // formata enquanto digita
          input.addEventListener('input', function(e){
            var pos = this.selectionStart;
            var before = this.value;
            this.value = formatCPF(this.value);
            // ajustar caret para final prático
            try {
              if (pos >= before.length) this.setSelectionRange(this.value.length, this.value.length);
              else this.setSelectionRange(pos, pos);
            } catch(err){}
          });

          // tratar colagem
          input.addEventListener('paste', function(e){
            var pasted = (e.clipboardData || window.clipboardData).getData('text');
            var digits = onlyDigits(pasted).slice(0,11);
            if (digits.length === 0) { e.preventDefault(); return; }
            e.preventDefault();
            this.value = formatCPF(digits);
          });

          // opcional: ao perder foco, valida simples e ajusta
          input.addEventListener('blur', function(){
            var digits = onlyDigits(this.value);
            if (digits.length > 0 && digits.length < 11) {
              // sinal de erro simples: mantém valor e destaca (pode melhorar)
              this.classList.add('invalid-cpf');
            } else {
              this.classList.remove('invalid-cpf');
            }
          });
        });
      });
    })();


