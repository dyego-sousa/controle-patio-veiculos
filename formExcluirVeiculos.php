<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';
?>
<table width="60%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr>
        <td height="60">
            <div align="center">
                <font face="Arial" size="4"><b>Excluir Dados do Veículo no Pátio</b></font>
            </div>
        </td>
    </tr>
</table>    
<?php
    if (!isset($_POST["ID"]) && !isset($_POST["enviar"])) {
?>
    <form method="POST" action="<?php echo $_SERVER["PHP_SELF"];?>">
        <div class="container" style="margin-top: 100px">        
            <div class="row">
                <div class="col s12">
                    <div class="input-field col s12">
                        <i class="material-icons prefix">confirmation_number</i>
                        <input type="text" name="ID" required>
                        <label for="ID">Código do Veículo:</label>
                    </div>
                </div>
            </div>        
            <div class="row center">
                <div class="col s12">
                    <button type="submit" class="waves-effect waves-light btn-large blue lighten-1" name="excluir" value="Excluir Dados do Veículo">
                        <i class="material-icons left">delete</i>Excluir Dados do Veículo
                    </button><br><br>
                    <div class="col s12">
                        <button class="waves-effect waves-light btn-large blue lighten-1">Não Lembra o Código?
                            <a href='pesqTodosVeiculos.php'>Clique Aqui</a>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
<?php
    } else if (!isset($_POST["enviar"])) {
        $ID = $_POST["ID"];
        $consulta = mysqli_query($conexao, "SELECT ID, num_assistencia, modelo_veiculo, placa_veiculo, date_format(data_entrada, '%d/%m/%Y') as data_entrada FROM veiculos WHERE ID = '$ID'");
        $linha = mysqli_num_rows($consulta);
        if ($linha == 0) {
            echo "Veículo não encontrado com o código $ID";
        } else {
            $campoVeiculo = mysqli_fetch_row($consulta);
            $numeroAssistencia = $campoVeiculo[1];
            $modeloVeiculo = $campoVeiculo[2];
            $placaVeiculo = $campoVeiculo[3];
            $dataEntrada = $campoVeiculo[4];
?>
            <form name="formVeiculos" method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
                <div class="container" style="margin-top: 100px">
                    <div class="row">
                        <div class="col s12">
                            <div class="input-field col s12">
                                <i class="material-icons prefix">confirmation_number</i>
                                <input type="text" name="numeroAssistencia" value="<?php echo $numeroAssistencia;?>" readonly>
                                <label for="numeroAssistencia">Número de Assistência:</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col s12">
                            <div class="input-field col s12">
                                <i class="material-icons prefix">directions_car</i>
                                <input type="text" name="modeloVeiculo" value="<?php echo $modeloVeiculo;?>" readonly>
                                <label for="modeloVeiculo">Modelo do Veículo:</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col s12">
                            <div class="input-field col s12">
                                <i class="material-icons prefix">confirmation_number</i>
                                <input type="text" name="placaVeiculo" value="<?php echo $placaVeiculo;?>" readonly>
                                <label for="placaVeiculo">Placa do Veículo:</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col s12">
                            <div class="input-field col s12">
                                <i class="material-icons prefix">event_note</i>
                                <input type="text" name="dataEntrada" value="<?php echo $dataEntrada;?>" readonly>
                                <label for="dataEntrada">Data de Entrada:</label>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="ID" value="<?php echo $ID;?>">
                <input type="hidden" name="enviar" value="S"><br>
                <div align="center">
                    <button type="submit" class="waves-effect waves-light btn-large blue lighten-1" name="excluir" value="Excluir Dados do Veículo">
                        <i class="material-icons left">delete</i>Deseja Realmente Excluir o Veículo?
                    </button>
                </div>
            </form>
<?php
            mysqli_close($conexao);
        }
    } else {
        $ID = $_POST["ID"];

        // Exclusão do veículo
        $deleta = mysqli_query($conexao, "DELETE FROM veiculos WHERE ID = '$ID'");

        if (mysqli_affected_rows($conexao) > 0) {
            echo "<p align='center'>Veículo excluído com sucesso!</p>";
        } else {
            $erro = mysqli_error($conexao);
            echo "<p align='center'>Erro: $erro</p>";
        }
        mysqli_close($conexao);
    }
?>
<?php
    include_once 'includes/rodape.php';
?>