<?php
$servidor = "localhost";
$usuario = "root";
$senha = "alunolab";
$banco = "db_calendario"; 

// Criando a conexão
$conn = new mysqli($servidor, $usuario, $senha, $banco);

// Checando se deu algum erro
if ($conn->connect_error) {
    die("A conexão falhou: " . $conn->connect_error);
}
?>