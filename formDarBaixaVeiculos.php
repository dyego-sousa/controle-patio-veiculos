<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';
?>

<form method="POST" action="darBaixaVeiculo.php">
    <div class="container" style="margin-top: 100px">
        <b>Selecione o veículo que deseja dar baixa:<br>
        <select name="veiculoID" required>
            <?php
                // Busca os veículos que ainda não foram baixados (sem data de saída)
                $buscaVeiculos = mysqli_query($conexao, "SELECT ID, modelo_veiculo, placa_veiculo FROM veiculos WHERE data_saida IS NULL");
                while($veiculo = mysqli_fetch_array($buscaVeiculos)) {
                    echo "<option value='".$veiculo['ID']."'>".$veiculo['modelo_veiculo']." - ".$veiculo['placa_veiculo']."</option>";
                }
            ?>
        </select><br/><br/>
        <label for="dataSaida">Data de Saída:</label>
        <input type="date" name="dataSaida" required><br/><br/>

        <button type="submit" class="waves-effect waves-light btn-large blue lighten-1" name="darBaixa" value="Dar Baixa">
            <i class="material-icons left">done</i>Dar Baixa
        </button>
    </div>
</form>

<?php
    include_once 'includes/rodape.php';
?>
