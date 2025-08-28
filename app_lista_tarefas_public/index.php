<?php
	$acao= 'pendentes';
	require 'controller.tarefas.php';
/* 	echo '<pre>';
	print_r($pendentes);
	echo '</pre>';  */

?>
<html>
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>App Lista Tarefas</title>

		<link rel="stylesheet" href="css/estilo.css">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">
	</head>
	<script>
		function editar (id, tarefa){
			//criar um form
			let form= document.createElement('form')
			form.action='controller.tarefas.php?acao=atualizar'
			form.method='post'
			form.className="row"
			//criar um input para entrada do texto
			let inputTarefa= document.createElement('input')
			inputTarefa.type= 'text'
			inputTarefa.name= 'tarefa'
			inputTarefa.className= 'col-8 form-control'
			inputTarefa.value= tarefa

			//input hidden para id da tarefa
			let inputId= document.createElement('input')
			inputId.type= 'hidden'
			inputId.name= 'id'
			inputId.value= id

			// criar o botão do form
			let button= document.createElement('button')
			button.type= 'submit'
			button.className='col-4 btn btn-info'
			button.innerHTML= 'Atualizar'
			//incluir input no form
			form.appendChild(inputTarefa)
			//incluir input id no form
			form.appendChild(inputId)
			//incluir butao no form
			form.appendChild(button)
			
			console.log(form)
			//limpar texto
			let tarefaid= document.getElementById('tarefa_'+id)
			tarefaid.innerHTML=''			
			tarefaid.insertBefore(form, tarefaid[0])

		}
		function remover(id){
			//alert(id)
			location.href='controller.tarefas.php?acao=remover&id='+id
		}
		function realizado(id){
			//alert(id)
			location.href='controller.tarefas.php?acao=realizado&id='+id
		}
		
	</script>
	<body>
		<nav class="navbar navbar-light bg-light">
			<div class="container">
				<a class="navbar-brand" href="#">
					<img src="img/logo.png" width="30" height="30" class="d-inline-block align-top" alt="">
					App Lista Tarefas
				</a>
			</div>
		</nav>

		<div class="container app">
			<div class="row">
				<div class="col-sm-3 menu">
					<ul class="list-group">
						<li class="list-group-item"><a href="#">Tarefas pendentes</a></li>
						<li class="list-group-item"><a href="nova_tarefa.php">Nova tarefa</a></li>
						<li class="list-group-item active"><a href="todas_tarefas.php">Todas tarefas</a></li>
					</ul>
				</div>

				<div class="col-sm-9">
					<div class="container pagina">
						<div class="row">
							<div class="col">
								<h4>Tarefas pendentes</h4>
								<hr />
								<?php 
									foreach ($pendentes as $key => $tarefa) {?>
									<div class="row mb-3 d-flex align-items-center tarefa" >
									<div class="col-sm-9" id="tarefa_<?= $tarefa->id?>">
										<?= $tarefa->tarefa?> (<?= $tarefa->status?>)
									</div>
									<div class="col-sm-3 mt-2 d-flex justify-content-between">
										<i class="fas fa-trash-alt fa-lg text-danger" onclick="remover(<?= $tarefa->id?>)"></i>
										<?php if($tarefa->status=='pendente'){
										?>
										<i class="fas fa-edit fa-lg text-info" onclick="editar(<?= $tarefa->id?>, '<?= $tarefa->tarefa?>')"></i>
										<i class="fas fa-check-square fa-lg text-success" onclick="realizado(<?= $tarefa->id?>)"></i>
										<?php
										}
										?>
									</div>
								</div>									
								<?php }?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</body>
</html>