<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';

    // Obter a data atual do sistema
    $dataAtual = date("Y-m-d");

    // Consulta SQL incluindo o campo 'diarias', 'data_entrada', 'data_saida', 'seguradora' e 'tem_chave'
    $sqlVeiculo = mysqli_query($conexao, "SELECT ID, modelo_veiculo, placa_veiculo, 
        date_format(data_entrada, '%Y-%m-%d') as data_entrada, 
        date_format(data_saida, '%d/%m/%Y') as data_saida, 
        diarias, seguradora, tem_chave 
        FROM veiculos 
        ORDER BY ID") or die ("Não foi possível realizar a consulta.");
?>
<table width="60%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr>
        <td height="60">
            <div align="center"><font face="Arial" size="4"><b>Lista Todos os Veículos</b></font></div>
        </td>
    </tr>
</table>
<?php
    // Verifica se encontrou algum registro na tabela
    if(mysqli_num_rows($sqlVeiculo) > 0) {
?>
        <table class="striped">
        <tr>
            <td colspan="16"><div align="center"><font face="Arial" size="2"><b>Veículos Cadastrados</b></font></div></td>
        </tr>
        <tr>
            <td colspan="16"><div align="center"><font face="Arial" size="2"><b>Utilize as Teclas Ctrl+F para Encontrar o Código ou Modelo do Veículo</b></font></div></td>
        </tr>
        <tr>
            <td><b><font face="Arial" size="2">Código do Veículo</font></b></td>
            <td><b><font face="Arial" size="2">Seguradora</font></b></td>
            <td><b><font face="Arial" size="2">Modelo do Veículo</font></b></td>
            <td><b><font face="Arial" size="2">Placa do Veículo</font></b></td>
            <td><b><font face="Arial" size="2">Possui Chave?</font></b></td>
            <td><b><font face="Arial" size="2">Data de Entrada</font></b></td>
            <td><b><font face="Arial" size="2">Data de Saída</font></b></td>
            <td><b><font face="Arial" size="2">Diárias</font></b></td>
        </tr>
<?php
        // Listar os dados da tabela enquanto existirem registros
        while($arrayVeiculo = mysqli_fetch_array($sqlVeiculo)) {
            // Calcula o valor atualizado das diárias
            $dataEntrada = $arrayVeiculo['data_entrada'];
            $diasEstacionado = (strtotime($dataAtual) - strtotime($dataEntrada)) / (60 * 60 * 24);
            $valorDiaria = 50; // Defina o valor de uma diária
            $totalDiarias = $diasEstacionado * $valorDiaria;

            // Atualiza o valor da diária na tabela, se necessário
            mysqli_query($conexao, "UPDATE veiculos SET diarias = $totalDiarias WHERE ID = {$arrayVeiculo['ID']}");

?>
        <tr>
            <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['ID']; ?></font></b></td>
            <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['seguradora']; ?></font></b></td>
            <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['modelo_veiculo']; ?></font></b></td>
            <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['placa_veiculo']; ?></font></b></td>
            <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['tem_chave'] ? 'Sim' : 'Não'; ?></font></b></td>
            <td><b><font face="Arial" size="2"><?php echo date("d/m/Y", strtotime($arrayVeiculo['data_entrada'])); ?></font></b></td>
            <td><b><font face="Arial" size="2"><?php echo $arrayVeiculo['data_saida'] ? $arrayVeiculo['data_saida'] : 'N/A'; ?></font></b></td>
            <td><b><font face="Arial" size="2"><?php echo "R$ " . number_format($totalDiarias, 2, ',', '.'); ?></font></b></td>
        </tr>
<?php
        } // Fecha o loop de listagem dos veículos
?>
        </table>
<?php
    } else {
        echo "<br><br><div align=center><font face=Arial size=2>Desculpe, não foram encontrados veículos.<br><br></font></div>";
    }
    mysqli_close($conexao);
    include_once 'includes/rodape.php';
?>