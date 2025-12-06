<?php
//arquivo responsável por se conectar ao banco

$endereco = "localhost";
$nome = "hotelbd";
$usuario = "root";
$senha = "";

$conexao=mysqli_connect($endereco, $usuario, $senha, $nome);

//se houver erro na conexâo
if(!$conexao){
    echo "Erro de conexao!";
    die("Erro na conexão! ".mysqli_connect_error());
}else{
    echo "Parabéns Conectou! ";
}
?>