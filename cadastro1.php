<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro do cliente</title>
    <link rel="stylesheet" href="css/cadastro.css">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/tema.css">
    <link rel="stylesheet" href="css/acessibilidade.css">
</head>
<body>
       <div>
              <!-- Avatar principal -->
              <img class="imglogin" id="avatarPrincipal" src="img/image-removebg-preview (2).png" alt="Avatar" style="width: 100px; height: 100px; margin-bottom: 20px; cursor: pointer;">
              <form action="action_cliente.php" method="post" id="form-contato" enctype="multipart/form-data">
                     <!-- Campo oculto para acao -->
                     <input type="hidden" name="acao" value="incluir">
                     <!--<fieldset> -->
                            <legend><h1>Formulário - Cadastro de Cliente</h1></legend>

                            <div class="form-group">
                                   <label for="nome">Nome</label>
                                   <input type="text" class="input" id="nome" name="nome" placeholder="Informe o Nome">
                                   <span class="msg-erro msg-nome"></span>
                            </div>

                            <div class="form-group">
                                   <label for="email">E-mail</label>
                                   <input type="email" class="input" id="email" name="email" placeholder="Informe o E-mail">
                                   <span class='msg-erro msg-email'></span>
                            </div>

                            <div class="form-group">
		<label for="cpf">CPF</label>
		<input type="text" class="input" id="cpf" name="cpf" maxlength="14" placeholder="000.000.000-00" required>
		<span class='msg-erro msg-cpf'></span>
	</div>

	<div class="form-group">
		<label for="telefone">Celular (com DDD)</label>
		<input type="tel" class="input" id="telefone" name="telefone" maxlength="11" placeholder="11999998888" required>
		<span class='msg-erro msg-telefone'></span>
	</div>

	<div class="form-group">
		<label for="instagram">Instagram</label>
		<input type="text" class="input" id="instagram" name="instagram" placeholder="@seuinsta">
		<span class='msg-erro msg-instagram'></span>
	</div>

	<div class="form-group">
		<label for="profissao">Profissão</label>
		<select name="profissao" id="profissao" class="input" required>
			<option value="">-- Selecionar profissão --</option>
			<option value="Estudante">Estudante</option>
			<option value="Professor">Professor</option>
			<option value="Desenvolvedor">Desenvolvedor</option>
			<option value="Médico">Médico</option>
			<option value="Engenheiro">Engenheiro</option>
			<option value="Outro">Outro</option>
		</select>
		<span class='msg-erro msg-profissao'></span>
	</div>

                            <div class="form-group">
                                   <label for="data_nascimento">Data de Nascimento</label>
                                   <input type="date" class="input" id="data_nascimento" name="data_nascimento" placeholder="Informe sua data de nascimento">
                                   <span class='msg-erro msg-data'></span> 
                            </div>

                            <div class="form-group">
                                   <label for="senha">Senha</label>
                                   <input type="password" id="senha" name="senha" class="input" placeholder="Senha">
                                   <button type="button" id="toggleSenha" style="position:absolute; right:10px;  background:none; border:none; cursor:pointer; padding:0;">
                                          <img id="iconeSenha" src="img/gato mascara-login2.png" alt="Mostrar senha" style="height:45px;">
                                   </button>
                                   <span class='msg-erro msg-senha'></span>
                            </div>

                            <div class="form-group">
                                   <input type="submit" value="Cadastrar" class="btn float-right login_btn">
                            </div>
                     <!--</fieldset>-->
              </form>

              <!-- Modal para Avatares -->
              <div id="modalImg" class="modal">
                     <div class="modal-content">
                            <span id="closeModal" class="close">&times;</span>
                            <h2>Opções do avatar</h2>
                            <p>Aqui você pode escolher ou alterar sua foto de perfil!</p>
                            <div class="avatar-options">
                                   <div class="avatar-circle"><img src="img/icone 1.png" alt="Avatar 1"></div>
                                   <div class="avatar-circle"><img src="img/icone 2.png" alt="Avatar 2"></div>
                                   <div class="avatar-circle"><img src="img/icone 3.png" alt="Avatar 3"></div>
                                   <div class="avatar-circle"><img src="img/icone 4.png" alt="Avatar 4"></div>
                                   <div class="avatar-circle"><img src="img/icone 5.png" alt="Avatar 5"></div>
                                   <div class="avatar-circle"><img src="img/icone 6.png" alt="Avatar 6"></div>
                            </div>
                            <label class="avatar-upload">
                                   <span>Escolher foto do dispositivo</span>
                                   <input type="file" accept="image/*" style="display:none; cursor:pointer;" id="avatarInput">
                            </label>
                     </div>
              </div>
       </div>

</div>
<script src="js/cadastro.js"></script>
<script src="js/tema.js"></script>
<script scr="js/acessibilidade.js"></script>

              <!-- Botão de alternância de tema -->
  <div class="tema">
    <div class="modo" id="modo">
      <div class="indicador">
        <img src="img/icone tema.png" alt="Alternar tema" style="width: 100%; height: 100%;">
      </div>
    </div>
  </div>

  <button class="btn-acessibilidade" onclick="toggleMenu()">
    <img src="img/acessibilidade.png" alt="Acessibilidade" style="width: 100%; border-radius: 50px;">
  </button>

  <div class="menu-acessibilidade" id="menuAcessibilidade">
    <button onclick="aumentarFonte()">🔡 Aumentar Fonte</button>
    <button id="btnLeituraHover" onclick="toggleLeituraHover()">🔊 Ativar Leitura ao Mouse</button>

<div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
      <div class="vw-plugin-top-wrapper"></div>
    </div>
</div>
<script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
<script>
    new window.VLibras.Widget('https://vlibras.gov.br/app' );
</script>

  </div>
  <script>
(function(){
  function somenteNumeros(str){ return str.replace(/\D/g,''); }

  function validaCPF(cpf){
    cpf = somenteNumeros(cpf);
    if(cpf.length !== 11) return false;
    if(/^(\d)\1+$/.test(cpf)) return false;
    let soma=0, resto;
    for(let i=1;i<=9;i++) soma += parseInt(cpf.substring(i-1,i)) * (11 - i);
    resto = (soma * 10) % 11; if (resto === 10) resto = 0;
    if (resto !== parseInt(cpf.substring(9,10))) return false;
    soma = 0;
    for(let i=1;i<=10;i++) soma += parseInt(cpf.substring(i-1,i)) * (12 - i);
    resto = (soma * 10) % 11; if (resto === 10) resto = 0;
    if (resto !== parseInt(cpf.substring(10,11))) return false;
    return true;
  }

  function validaTelefone(tel){
    tel = somenteNumeros(tel);
    // exige 10 ou 11 dígitos; preferencial 11 para celular com 9
    return tel.length === 11 && /^9\d{8}$/.test(tel.slice(-9));
  }

  const form = document.getElementById('form-contato');
  if (!form) return;
  form.addEventListener('submit', function(e){
    const cpf = document.getElementById('cpf').value || '';
    const tel = document.getElementById('telefone').value || '';
    const profissao = document.getElementById('profissao').value || '';

    if (!validaCPF(cpf)){
      e.preventDefault();
      alert('CPF inválido. Verifique o formato e os dígitos.');
      return false;
    }
    if (!validaTelefone(tel)){
      e.preventDefault();
      alert('Telefone inválido. Envie o celular com DDD (11 dígitos). Ex: 11999998888');
      return false;
    }
    if (!profissao){
      e.preventDefault();
      alert('Selecione a profissão.');
      return false;
    }
    // permite envio; backend também deve validar
    return true;
  });
})();
</script>
</html>