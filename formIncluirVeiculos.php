<?php
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';
?>
<table width="60%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr>
        <td height="60">
            <div align="center">
                <font face="Arial" size="4"><b>Cadastro de Veículos no Pátio</b></font>
            </div>
        </td>
    </tr>
</table>    
<form name="formVeiculos" id="formVeiculos" method="POST" action="incluirVeiculos.php">
<div class="container" style="margin-top: 100px">        
    <div class="row">
        <div class="col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">confirmation_number</i>
                <input type="text" name="num_assistencia" required>
                <label for="num_assistencia">Número de Assistência:</label>
            </div>
        </div>
        <div class="row">
        <div class="col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">business</i>
                <input type="text" name="seguradora" required>
                <label for="seguradora">Seguradora:</label>
            </div>
        </div>
    </div>        
    <div class="row">
        <div class="col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">directions_car</i>
                <input type="text" name="modelo_veiculo" required>
                <label for="modelo_veiculo">Modelo do Veículo:</label>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">confirmation_number</i>
                <input type="text" name="placa_veiculo" required>
                <label for="placa_veiculo">Placa do Veículo:</label>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">vpn_key</i>
                <label>
                    <input type="checkbox" name="tem_chave" value="1"/>
                    <span>Veículo possui chave?</span>
                </label>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">event_note</i>
                <input type="date" name="data_entrada" required>
                <label for="data_entrada">Data de Entrada:</label>
            </div>
        </div>
    </div>
    </div>
</div><br/><br/>
<div align="center">
    <button type="submit" class="waves-effect waves-light btn-large blue lighten-1" name="cadVeiculo" value="Cadastrar Veículo">
        <i class="material-icons left">assignment_ind</i>Cadastrar Veículo
    </button>
</div>
</form>
<?php
    include_once 'includes/rodape.php';
?>