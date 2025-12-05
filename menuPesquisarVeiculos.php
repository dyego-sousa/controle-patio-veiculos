<?php
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';
?>   
<table width="55%" cellspacing="0" cellpadding="0" border="0">
    <tr>                 
        <td width="130%" align="center"><b>Menu Pesquisar Veículos</b></td>                  
    </tr>        
</table>
<ul>
    <li class="row"><a href="pesqTodosVeiculos.php"><i class="material-icons left">search</i>Todos</a></li>
    <li class="row"><a href="formPesquisarTermosVeiculos.php"><i class="material-icons left">search</i>Escolher Termo de Pesquisa</a></li>
</ul>
</div>
<?php
    include_once 'includes/rodape.php';
?>
