<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';
?>
<table width="60%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr>
        <td height="60"><div align="center"><font face="Arial" size="4"><b>Pesquisar por Número de Assistência, Modelo ou Placa de Veículos</b></font></div></td>
    </tr>
</table>      
<form method="POST" action="resultadoPesquisarTermosVeiculos.php">
<div class = "container" style="margin-top: 100px">
    <b>Selecione Número de Assistência, Modelo ou Placa do Veículo:<br>
    <select name="veicItemPesquisa">
        <option value="num_assistencia"><b>Número de Assistência</option>    
        <option value="modelo_veiculo"><b>Modelo do Veículo</option>
        <option value="placa_veiculo"><b>Placa do Veículo</option>
        </select><br/><br/>
        <div class = "col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">keyboard</i>
                <input type="text" name="veicTermoPesquisa" required>
                <label for="veicTermoPesquisa">Digite um Termo Conforme Item Escolhido Acima</label>
            </div>
        <b></br>
        <button type="submit" class="waves-effect waves-light btn-large blue lighten-1" name="pesqVeiculo" value="Pesquisar"><i class="material-icons left">directions_car</i>Pesquisar Veículo</button>
    </div>
</form>
<?php
    include_once 'includes/rodape.php';
?>
