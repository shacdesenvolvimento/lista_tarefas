<?php
require '../../app_lista_tarefas/tarefa.model.php';
require '../../app_lista_tarefas/tarefa.service.php';
require '../../app_lista_tarefas/conexao.php';


$acao= isset($_GET['acao']) ? $_GET['acao']:$acao;

$conexao= new Conexao();
$tarefa= new Tarefa();
$tarefaservice= new TarefaService($conexao, $tarefa); 

if($acao=='create'){    
    $tarefa->__set('tarefa', $_POST['tarefas']);    
    $tarefaservice->create();

    header('Location: nova_tarefa.php?nova=1');
}elseif ($acao=='recuperar') {
   $recuperar= $tarefaservice->recuperar();
}elseif($acao=='atualizar'){
    $tarefa->__set('tarefa',$_POST['tarefa']);
    $tarefa->__set('id',$_POST['id']);
    $retorno= $tarefaservice->atualizar();
    if($retorno==1){
         header('Location: todas_tarefas.php');
    }
    /* echo '<pre>';
    print_r($_POST);
    echo '<pre>'; */
}elseif ($acao=='remover') {
    $tarefa->__set('id', $_GET['id']);
    $retorno= $tarefaservice->delete();
    if($retorno==1){
         header('Location: todas_tarefas.php');
    }
}elseif ($acao=='realizado') {
    $tarefa->__set('id', $_GET['id']);
    $tarefa->__set('id_status', 2);
    $retorno= $tarefaservice->realizado();
    if($retorno==1){
         header('Location: todas_tarefas.php');
    }
}elseif ($acao=='pendentes') {
    $tarefa->__set('id_status',1);
    $pendentes= $tarefaservice->pendentes();
}




