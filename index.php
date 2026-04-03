<?php 
    include 'conexao.php';

    // Pega o mês e o ano da URL, ou usa a data atual caso não existam.
    $mesAtual = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)(date('m'));
    $anoAtual = isset($_GET['ano']) ? (int)$_GET['ano'] : (int)(date('Y'));
    
    $dataAtual = strtotime("{$anoAtual}-{$mesAtual}-01");
    
    // Calcula o mês e ano anterior/próximo
    $mesAnt = date('m', strtotime('-1 month', $dataAtual));
    $anoAnt = date('Y', strtotime('-1 month', $dataAtual));
    
    $mesProx = date('m', strtotime('+1 month', $dataAtual));
    $anoProx = date('Y', strtotime('+1 month', $dataAtual));

    // Primeiro dia e total de dias do mês
    $primeiroDia = date('w', $dataAtual);
    $diasMes = date('t', $dataAtual); // Ajustado para plural para bater com o loop
    $diaAtual = (int)date('j');

    $anoHoje = (int)date('Y');
    $mesHoje = (int)date('m');

    // Busca as tarefas apenas do mês e ano atuais do calendário
    $diasComTarefa = [];
    $sql = "SELECT dia FROM tarefas WHERE MONTH(dia) = $mesAtual AND YEAR(dia) = $anoAtual";
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        while($row = $resultado->fetch_assoc()) {
            // Extrai apenas o número do dia e guarda na nossa lista
            $diasComTarefa[] = (int)date('d', strtotime($row['dia']));
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-br"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
     <!-- Link para os ícones do Bootstrap -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <title>Calendário</title>
</head>
<body>
    <div class="container-calendario">
        
        <div class="nav">
            <a href="?mes=<?php echo $mesAnt; ?>&ano=<?php echo $anoAnt; ?>" class="btn-seta">
            <i class="bi bi-arrow-left-short"></i>
            </a>
        
            <h2><?php echo date('F Y', $dataAtual); ?></h2>
        
            <a href="?mes=<?php echo $mesProx; ?>&ano=<?php echo $anoProx; ?>" class="btn-seta">
            <i class="bi bi-arrow-right-short"></i>
            </a>
        </div>

        <div class="container">
        <table>
            <tr>
                <th>Sun</th>
                <th>Mon</th>
                <th>Tud</th>
                <th>Wed</th>
                <th>Thu</th>
                <th>Fri</th>
                <th>Sat</th>
            </tr>
            
            <?php
            // AQUI COMEÇA A GERAÇÃO DOS DIAS DENTRO DA TABELA
            echo '<tr>';

            // 1. Preenche os espaços vazios antes do primeiro dia do mês
            if ($primeiroDia > 0) {
                echo '<td colspan="' . $primeiroDia . '" class="empty"></td>';
            }

            $dia = 1;
            // 2. O loop vai iterar até preencher todos os dias
            for ($i = $primeiroDia; $i < 42; $i++) {
                
                if ($i % 7 == 0 && $i > $primeiroDia) {
                    echo '</tr><tr>';
                }

                if ($dia <= $diasMes) {
                    $classe = '';
                    
                    if ($dia == $diaAtual && $mesAtual == $mesHoje && $anoAtual == $anoHoje) {
                        $classe .= 'hoje ';
                    }
                    
                    if ($i % 7 == 0 || $i % 7 == 6) {
                        $classe .= 'fim-semana';
                    }

                    if (in_array($dia, $diasComTarefa)) {
                        $classe .= 'tem-tarefa ';
                    }

                    // Transforma o número em um link que envia a data exata para a URL
                    // Substitua aquela linha do link por esta:
                    echo '<td class="' . trim($classe) . '">';
                    echo '<a href="?mes=' . $mesAtual . '&ano=' . $anoAtual . '&dia=' . $dia . '" class="link-dia">' . $dia . '</a>';
                    echo '</td>';
                    $dia++;


                } else {
                    if ($i % 7 != 0) {
                        echo '<td class="empty"></td>';
                    } else {
                        break; 
                    }
                }
            }

            echo '</tr>'; 
            ?>
        </table>
        <div class="lista-tarefas">
            <div class="cards-container">
                <?php
                // Busca as tarefas
                $sqlTarefas = "SELECT * FROM tarefas WHERE MONTH(dia) = $mesAtual AND YEAR(dia) = $anoAtual ORDER BY dia ASC, hora ASC";
                $resultadoTarefas = $conn->query($sqlTarefas);

                if ($resultadoTarefas && $resultadoTarefas->num_rows > 0) {
                    // O loop repete para cada tarefa
                    while($tarefa = $resultadoTarefas->fetch_assoc()) {
                        echo '<div class="card-tarefa">';
                        echo $tarefa['descricao'];
                        echo '<a href="deletar.php?id=' . $tarefa['id'] . '"> X </a>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
        </div>

    </div>
    <?php if (isset($_GET['dia'])): ?>
        <div class="modal-fundo">
            <div class="modal-conteudo">
                <form action="salvar_tarefa.php" method="POST">
                </form>
        </div>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['dia'])): ?>
    <?php
        // Formata a data no padrão que o banco de dados e o <input type="date"> exigem (Ano-Mês-Dia)
        $diaSelecionado = sprintf("%04d-%02d-%02d", $anoAtual, $mesAtual, (int)$_GET['dia']);
    ?>
    <div class="modal-fundo">
        <div class="modal-conteudo">
            <h3>Nova Tarefa</h3>
            <form action="salvar_tarefa.php" method="POST">
                <label for="descricao">O que você precisa fazer?</label>
                <input type="text" id="descricao" name="descricao" required>
                
                <label for="dia">Data:</label>
                <input type="date" id="dia" name="dia" value="<?php echo $diaSelecionado; ?>" required>
                
                <label for="hora">Horário:</label>
                <input type="time" id="hora" name="hora" required>
                
                <div class="modal-botoes">
                    <button type="submit" class="btn-salvar">Salvar Tarefa</button>
                    <a href="index.php?mes=<?php echo $mesAtual; ?>&ano=<?php echo $anoAtual; ?>" class="btn-cancelar">Cancelar</a>
                </div>
            </form>

        </div>
    </div>
    <?php endif; ?>
</body>
</html>