<?php 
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

                    echo '<td class="' . trim($classe) . '">' . $dia . '</td>';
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
        </div>
    </div>
</body>
</html>