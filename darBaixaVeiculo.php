<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';

    if (isset($_POST['darBaixa'])) {
        $veiculoID = $_POST['veiculoID'];
        $dataSaida = $_POST['dataSaida'];

        // Atualiza o registro no banco de dados com a data de saída
        $sqlBaixa = "UPDATE veiculos SET data_saida = '$dataSaida' WHERE ID = '$veiculoID' AND data_saida IS NULL";
        if (mysqli_query($conexao, $sqlBaixa)) {
            echo "<div align=center>Baixa do veículo registrada com sucesso!</div>";
        } else {
            echo "<div align=center>Erro ao registrar a baixa: " . mysqli_error($conexao) . "</div>";
        }
    }
?>
<?php
    include_once 'includes/rodape.php';
?>
