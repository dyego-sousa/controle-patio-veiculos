<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc'; // Carrega a data atual do arquivo data.inc
    include_once 'includes/barraNavegacaoSuperior.php';
?>

<div>
    <table width="60%" border="0" cellspacing="0" cellpadding="0" align="center" class="striped">
        <tr>
            <td height="60">
                <div align="center">
                    <font face="Arial" size="4"><b>Cadastro de Veículos no Pátio</b></font>
                </div>
            </td>
        </tr>
    </table><br/>

    <?php
        // Recebe os dados do formulário
        $numAssistencia = $_POST["num_assistencia"];
        $seguradora = $_POST["seguradora"];
        $modeloVeiculo = $_POST["modelo_veiculo"];
        $placaVeiculo = $_POST["placa_veiculo"];
        $temChave = $_POST["tem_chave"]; // Novo campo "tem_chave"
        $dataEntrada = $_POST["data_entrada"];

        // Define a data atual com base no arquivo data.inc
        $dataAtual = date('Y-m-d'); // Ajuste conforme o formato de data em data.inc

        // Cálculo das diárias
        $dataEntradaObj = new DateTime($dataEntrada);
        $dataAtualObj = new DateTime($dataAtual);
        $intervalo = $dataEntradaObj->diff($dataAtualObj);
        $diasNoPatio = $intervalo->days;

        // Calcula as diárias somente se o veículo estiver há mais de 3 dias no pátio
        if ($diasNoPatio > 3) {
            $diarias = ($diasNoPatio - 3) * 50;  // R$ 50,00 por dia após o terceiro dia
        } else {
            $diarias = 0; // Sem cobrança se o veículo está no pátio há 3 dias ou menos
        }

        // O comando SQL que gravará os dados dos veículos na tabela veiculos, incluindo as diárias e o campo tem_chave
        $sql = mysqli_query($conexao, "
            INSERT INTO veiculos (num_assistencia, seguradora, modelo_veiculo, placa_veiculo, tem_chave, data_entrada, diarias)
            VALUES ('$numAssistencia', '$seguradora', '$modeloVeiculo', '$placaVeiculo', '$temChave', '$dataEntrada', '$diarias')
        ") or die("Erro no comando SQL!!!<br/>
        <b><a href='formIncluirVeiculos.php'><b>Voltar Para a Inclusão de Veículos</a><br/>".mysqli_error($conexao));

        echo "<div align=center>Os dados do veículo de assistência $numAssistencia foram cadastrados com sucesso!!! Veja abaixo os dados cadastrados.<br/><br/>";

        echo "<table class='striped'>";
        echo "<tr>";
        echo "<th><div>Número de Assistência</div></th>";
        echo "<th><div>Seguradora</div></th>";
        echo "<th><div>Modelo do Veículo</div></th>";
        echo "<th><div>Placa do Veículo</div></th>";
        echo "<th><div>Tem Chave</div></th>"; // Exibe o novo campo "tem_chave"
        echo "<th><div>Data de Entrada</div></th>";
        echo "<th><div>Diárias</div></th>";
        echo "</tr>";
        echo "<tr>";
        echo "<td>$numAssistencia</td>";
        echo "<td>$seguradora</td>";
        echo "<td>$modeloVeiculo</td>";
        echo "<td>$placaVeiculo</td>";
        echo "<td>" . ($temChave == 1 ? "Sim" : "Não") . "</td>"; // Exibe "Sim" ou "Não" para o campo "tem_chave"
        echo "<td>$dataEntrada</td>";
        echo "<td>R$ $diarias,00</td>";
        echo "</tr>";
        echo "</table><br/>";

        echo "<div align=center>O veículo está no pátio há $diasNoPatio dias.<br/>";
        if ($diarias > 0) {
            echo "O valor total de diárias é: R$ $diarias,00.<br/>";
        } else {
            echo "Ainda não há cobrança de diárias.<br/>";
        }

        echo "</div>";
    ?>
</div>

<?php
    include_once 'includes/rodape.php';
?>