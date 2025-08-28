<?php


class Conexao{
    private $local="localhost";
    private $dbname="lista_tarefas_db";
    private $user="root";
    private $pass="";
    public function conectar(){
        try {
            $conect= new PDO(
                "mysql:host=$this->local;dbname=$this->dbname",
                "$this->user",
                "$this->pass"
            );
            return $conect;
        } catch (PDOException $e) {
            echo '<p>'.$e->getMessage().'</p>';
        }
    }
}