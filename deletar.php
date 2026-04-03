<?php
include 'conexao.php';

//Captura o ID da tarefa que veio pendurado na URL
$id = $_GET['id'];

//Monta o comando SQL para deletar a tarefa específica
$sql = "DELETE FROM tarefas WHERE id = $id";

//Executa o comando
if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    exit;
} else {
    echo "Erro ao deletar: " . $conn->error;
}
$conn->close();
?>