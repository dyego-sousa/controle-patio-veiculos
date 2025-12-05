<?php
    include_once 'includes/cabecalho.php';    
?>
<div class="nav-bar-fixed">
    <nav>
        <div class="nav-wrapper blue lighten-1">
            <a href="#!" class="brand-logo">Menu de Opções</a>
            <a href="#" data-target="mobile-navbar" class="sidenav-trigger"><i class="material-icons">menu</i></a>
            <ul id="navbar-itens" class="right hide-on-med-and-down">
                <li><a href="formIncluirVeiculos.php">Incluir Veículo</a></li>
                <li><a href="formAlterarVeiculos.php">Alterar Veículo</a></li>
                <li><a href="formExcluirVeiculos.php">Excluir Veículo</a></li>
                <li><a href="formDarBaixaVeiculos.php">Baixar Veículo</a></li>
                <li><a href="menuPesquisarVeiculos.php">Pesquisar Veículo</a></li>
                <li><a href="relatorioVeiculos.php">Relatório de Veículos PDF</a></li>                
            </ul>
        </div>
    </nav>
    <ul id="mobile-navbar" class="sidenav">
        <li><a href="formIncluirVeiculos.php"><i class="material-icons left">assignment_turned_in</i>Incluir Veículo</a></li>
        <li><a href="formAlterarVeiculos.php"><i class="material-icons left">done</i>Alterar Veículo</a></li>
        <li><a href="formExcluirVeiculos.php"><i class="material-icons left">delete</i>Excluir Veículo</a></li>
        <li><a href="formDarBaixaVeiculos.php"><i class="material-icons left">search</i>Baixar Veículo</a></li>
        <li><a href="menuPesquisarVeiculos.php"><i class="material-icons left">search</i>Pesquisar Veículo</a></li>
        <li><a href="relatorioVeiculos.php"><i class="material-icons left">print</i>Relatório de Veículos PDF</a></li>
    </ul>
</div>
<div>
    <ul>
        <li class="row"><a href="formIncluirVeiculos.php"><i class="material-icons left">assignment_turned_in</i>Incluir Veículo</a></li>
        <li class="row"><a href="formAlterarVeiculos.php"><i class="material-icons left">done</i>Alterar Veículo</a></li>
        <li class="row"><a href="formExcluirVeiculos.php"><i class="material-icons left">delete</i>Excluir Veículo</a></li>
        <li class="row"><a href="formDarBaixaVeiculos.php"><i class="material-icons left">search</i>Baixar Veículo</a></li>
        <li class="row"><a href="menuPesquisarVeiculos.php"><i class="material-icons left">search</i>Pesquisar Veículo</a></li>
        <li><a href="relatorioVeiculos.php"><i class="material-icons left">print</i>Relatório de Veículos PDF</a></li>        
    </ul>        
</div>
<?php
    include_once 'includes/rodape.php';
?>
