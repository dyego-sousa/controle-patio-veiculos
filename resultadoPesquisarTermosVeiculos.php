<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';

    // Recebendo os dados do formulário
    $itemPesquisa = $_POST['veicItemPesquisa'];
    $termoPesquisa = $_POST['veicTermoPesquisa'];

    // Consultar o banco de dados com base no termo e item selecionado
    $sqlVeiculos = mysqli_query($conexao, "SELECT id, num_assistencia, seguradora, modelo_veiculo, placa_veiculo, 
        date_format(data_entrada, '%d/%m/%Y') as data_entrada, 
        date_format(data_saida, '%d/%m/%Y') as data_saida, 
        diarias, tem_chave 
        FROM veiculos 
        WHERE $itemPesquisa LIKE '%$termoPesquisa%' 
        ORDER BY num_assistencia") 
        or die("Erro na consulta.");

    // Verificar se encontrou resultados
    if(mysqli_num_rows($sqlVeiculos) > 0) {
?>
        <table class="striped" width="60%" align="center">
            <tr>
                <td><b><font face="Arial" size="2">ID</font></b></td>
                <td><b><font face="Arial" size="2">Número de Assistência</font></b></td>
                <td><b><font face="Arial" size="2">Seguradora</font></b></td>
                <td><b><font face="Arial" size="2">Modelo do Veículo</font></b></td>
                <td><b><font face="Arial" size="2">Placa do Veículo</font></b></td>
                <td><b><font face="Arial" size="2">Possui Chave?</font></b></td>
                <td><b><font face="Arial" size="2">Data de Entrada</font></b></td>
                <td><b><font face="Arial" size="2">Data de Saída</font></b></td>
                <td><b><font face="Arial" size="2">Diárias</font></b></td>
            </tr>
<?php
            // Exibir os dados encontrados
            while($arrayVeiculo = mysqli_fetch_array($sqlVeiculos)) {
?>
            <tr>
                <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['id']; ?></font></b></td>
                <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['num_assistencia']; ?></font></b></td>
                <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['seguradora']; ?></font></b></td>
                <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['modelo_veiculo']; ?></font></b></td>
                <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['placa_veiculo']; ?></font></b></td>
                <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['tem_chave'] ? 'Sim' : 'Não'; ?></font></b></td>
                <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['data_entrada']; ?></font></b></td>
                <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['data_saida'] ? $arrayVeiculo['data_saida'] : 'N/A'; ?></font></b></td>
                <td><b><font face="Arial" size="2"><?php echo "R$ " . number_format($arrayVeiculo['diarias'], 2, ',', '.'); ?></font></b></td>
            </tr>
<?php
            }
?>
        </table>
<?php
    } else {
        echo "<br/><br/><div align=center><font face=Arial size=2>Desculpe, não foram encontrados resultados para a pesquisa.</font></div>";
    }

    mysqli_close($conexao);
    include_once 'includes/rodape.php';
?>
