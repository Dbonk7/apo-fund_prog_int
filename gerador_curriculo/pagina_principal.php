<html>
	<head>
		<meta charset="utf-8">
		<title>Gerador de Currículo</title>
		<link rel="stylesheet" href="style.css">
		<script src="script.js"></script>
	</head> 

	<body>
		<header class="topo" style="display: flex; flex-direction: column; align-items: center;"> 
			<!-- <img alt="Gerador de Currículo" src="logoclt.png" style="max-width: 150px;"> -->
			<h1>Gerador de Currículo</h1>
		</header>

		<form action="processamento.php" method="post">
			<fieldset>

				<h3 class="dados_p"> DADOS PESSOAIS </h3>

				<div class="container-infos">
					<div class="flex-item">
						<label for="name">Nome Completo:</label>
						<input type="text" id="name" name="name" required="">
					</div>
					<div class="flex-item">
						<label for="idade">Idade:</label>
						<input type="text" id="idade" name="idade">
					</div>
				</div>

				<div class="container-infos">
					<div class="flex-item">
						<label for="email">Email:</label>
						<input type="text" id="email" name="email" required="">
					</div>
					<div class="flex-item">
						<label for="number">Telefone:</label>
						<input type="text" id="number" name="number">
					</div>
				</div>

				<div class="container-infos">
					<div class="flex-item">
						<label for="nac">Nacionalidade:</label>
						<input type="text" id="nac" name="nac">
					</div>
					<div class="flex-item">
						<label for="sex">Sexo:</label>
						<input type="text" id="sex" name="sex">
					</div>
				</div>

				<div class="container-infos">
					<div class="flex-item">
						<label for="city">Cidade:</label>
						<input type="text" id="city" name="city">
					</div>
					<div class="flex-item">
						<label for="estado">Estado:</label>
						<select id="estado" name="estado">
							<option value=""></option>
							<option value="1">Acre</option>
							<option value="2">Alagoas</option>
							<option value="3">Amapá</option>
							<option value="4">Amazonas</option>
							<option value="5">Bahia</option>
							<option value="6">Ceará</option>
							<option value="7">Distrito Federal</option>
							<option value="8">Espírito Santo</option>
							<option value="9">Goiás</option>
							<option value="10">Maranhão</option>
							<option value="11">Mato Grosso</option>
							<option value="12">Mato Grosso do Sul</option>
							<option value="13">Minas Gerais</option>
							<option value="14">Pará</option>
							<option value="15">Paraíba</option>
							<option value="16">Paraná</option>
							<option value="17">Pernambuco</option>
							<option value="18">Piauí</option>
							<option value="19">Rio de Janeiro</option>
							<option value="20">Rio Grande do Norte</option>
							<option value="21">Rio Grande do Sul</option>
							<option value="22">Rondônia</option>
							<option value="23">Roraima</option>
							<option value="24">Santa Catarina</option>
							<option value="25">São Paulo</option>
							<option value="26">Sergipe</option>
							<option value="27">Tocantins</option>
						</select>
					</div>
				</div>

				<div class="container-infos">
					<div class="flex-item">
						<label for="estado_civil">Estado Civil:</label>
						<select id="estado_civil" name="estado_civil">
							<option value=""></option>
							<option value="1">Solteiro(a)</option>
							<option value="2">Casado(a)</option>
							<option value="3">União Estável</option>
							<option value="4">Separado(a)</option>
							<option value="5">Divorciado(a)</option>
							<option value="6">Viúvo(a)</option>
						</select>
					</div>
					<div class="flex-item">
						<label for="filhos">Tem Filhos:</label>
						<select id="filhos" name="filhos">
							<option value=""></option>
							<option value="N">Não</option>
							<option value="S">Sim</option>
						</select>
					</div>
				</div>

				<div class="container-infos">
					<div class="flex-item">
						<label for="foto_link">Link/URL da Foto (opicional):</label>
						<input type="url" id="foto_link" name="foto_link" placeholder="https://exemplo.com/sua_foto.png">
					</div>
				</div>

				<hr>
			</fieldset>

			<fieldset>
				<hr>
					<h3 class="forms_acad"> FORMAÇÃO ACADÊMICA </h3>

					<div id="formacao-academica-container">
					</div>

					<div style="display: flex; justify-content: space-between; align-items: center;">
						<button type="button" id="add-formacao-academica">Adicionar Formação Acadêmica</button>
					</div>
				<hr>
			</fieldset>

			<fieldset>
				<hr>
					<h3 class="forms_acad"> EXPERIÊNCIA PROFISSIONAL </h3>

					<div id="experiencia-profissional-container">
					</div>

					<div style="display: flex; justify-content: space-between; align-items: center;">
						<button type="button" id="add-experiencia-profissional">Adicionar Experiência Profissional</button>
					</div>
				<hr>
			</fieldset>

			<fieldset>
				<hr>
					<h3 class="qual_cursos"> QUALIFICAÇÕES E CURSOS ADICIONAIS </h3>

					<div id="qualificacoes-cursos-container">
					</div>

					<div style="display: flex; justify-content: space-between; align-items: center;">
						<button type="button" id="add-qualificacoes-cursos">Adicionar Curso/Qualificação</button>
					</div>
				<hr>
			</fieldset>

			<fieldset>
				<h3 class="forms_acad"> HABILIDADES E CONHECIMENTOS ADICIONAIS </h3>

				<div>
					<label for="addHabilidades">Deixe aqui suas Habilidades, Capacidades e Conhecimentos adicionais:</label>
					<input type="text" name="addHabilidades" id="addHabilidades">
				</div>
			</fieldset>

			<button type="submit" class="submit-btn">Gerar Currículo</button>
		</form>
	</body>
</html>

