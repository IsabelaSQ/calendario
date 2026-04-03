<?php
    //Conecta com o arquivo conexão que está conectado com SQL
    include 'conexao.php';

    //Captura os dados enviados do calendario
    $descricao = $_POST['descricao'];
    $dia = $_POST['dia'];
    $hora = $_POST['hora'];

    // Monta o comando SQL com as nossas variáveis
    $sql = "INSERT INTO tarefas (descricao, dia, hora) VALUES ('$descricao', '$dia', '$hora')";

    // Executa o comando e verifica se deu tudo certo
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erro: " . $sql . "<br>" . $conn->error;
    }

    // 5. Fecha a conexão
    $conn->close();
?>