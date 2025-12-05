<?php
    // Evita erros de saída ou espaço em branco
    ob_start();  // Inicia o buffer de saída

    // Faz a conexão com o banco de dados
    require_once("includes/conectarBD.php");

    // Carrega a data atual do arquivo 'data.inc'
    require('includes/data.inc');  // Se 'data.inc' não precisar mostrar nada, ele agora está encapsulado no buffer

    // Inclui a biblioteca FPDF
    define('fpdf186/FPDF_FONTPATH', 'font/');
    require('fpdf186/fpdf.php');

    // Função para calcular a diferença de dias
    function calcularDiarias($data_entrada) {
        $valor_diaria = 50.00;  // Valor fixo da diária
        $data_entrada = DateTime::createFromFormat('d/m/Y', $data_entrada);  // Converte a string para objeto DateTime no formato d/m/Y
        $data_atual = new DateTime();  // Usa a data atual
        $intervalo = $data_entrada->diff($data_atual);  // Calcula a diferença entre as datas
        $dias = $intervalo->days;  // Número de dias de diferença

        // Se o carro está no pátio por menos de 3 dias, a diária é 0
        if ($dias < 3) {
            return 0;
        }

        // Se já passou do terceiro dia, cobra diária apenas pelos dias a partir do terceiro
        $dias_cobrados = $dias - 2;  // Subtrai os dois primeiros dias

        // Retorna o valor atualizado das diárias
        return $dias_cobrados * $valor_diaria;
    }

    // Instancia a classe FPDF para criar o PDF
    $pdfVeiculo = new FPDF("P","mm","A4");
    $pdfVeiculo->AddPage();

    // Define a fonte a ser utilizada
    $pdfVeiculo->SetFont('Arial', 'B', 10);

    // Cabeçalho do relatório
    $pdfVeiculo->SetY("13");
    $pdfVeiculo->Cell(0,5,utf8_decode('Imaginária Produtos de Informática Ltda - IPIL'),0,1,'R');
    $pdfVeiculo->Cell(0,0,'',1,1,'L');
    $pdfVeiculo->Ln(8);

    // Títulos das colunas
    $pdfVeiculo->Cell(20, 5, 'ID');
    $pdfVeiculo->SetX(30);
    $pdfVeiculo->Cell(40, 5, 'Modelo');
    $pdfVeiculo->SetX(70);
    $pdfVeiculo->Cell(30, 5, 'Placa');
    $pdfVeiculo->SetX(100);
    $pdfVeiculo->Cell(30, 5, 'Data de Entrada');
    $pdfVeiculo->SetX(130);
    $pdfVeiculo->Cell(30, 5, 'Seguradora');
    $pdfVeiculo->SetX(160);
    $pdfVeiculo->Cell(20, 5, 'Chave');
    $pdfVeiculo->SetX(180);
    $pdfVeiculo->Cell(30, 5, 'Diárias (R$)');

    // Busca os dados no banco de dados
    $busca = mysqli_query($conexao, "SELECT ID, modelo_veiculo, placa_veiculo, date_format(data_entrada, '%d/%m/%Y') as data_entrada, seguradora, tem_chave 
        FROM veiculos WHERE data_saida IS NULL");

    while ($resultado = mysqli_fetch_array($busca)) {
        // Calcula as diárias atualizadas com base na data de entrada no formato d/m/Y
        $diariaAtualizada = calcularDiarias($resultado['data_entrada']);

        // Adiciona os dados no PDF
        $pdfVeiculo->Ln(8);
        $pdfVeiculo->Cell(20, 5, $resultado['ID']);
        $pdfVeiculo->SetX(30);
        $pdfVeiculo->Cell(40, 5, utf8_decode($resultado['modelo_veiculo']));
        $pdfVeiculo->SetX(70);
        $pdfVeiculo->Cell(30, 5, utf8_decode($resultado['placa_veiculo']));
        $pdfVeiculo->SetX(100);
        $pdfVeiculo->Cell(30, 5, $resultado['data_entrada']);  // Mostra a data no formato d/m/Y
        $pdfVeiculo->SetX(130);
        $pdfVeiculo->Cell(30, 5, utf8_decode($resultado['seguradora']));
        $pdfVeiculo->SetX(160);
        $pdfVeiculo->Cell(20, 5, $resultado['tem_chave'] ? 'Sim' : 'Não');  // Adiciona a informação de chave
        $pdfVeiculo->SetX(180);
        $pdfVeiculo->Cell(30, 5, 'R$ ' . number_format($diariaAtualizada, 2, ',', '.'));
    }

    // Rodapé do relatório
    $pdfVeiculo->SetY("270");
    $data = date("d/m/Y");
    $rodape = "Impresso em: ".$data;
    $logo = utf8_decode("Imaginária N1");
    $pdfVeiculo->Cell(0,0,'',1,1,'L');
    $pdfVeiculo->Cell(0,5, $logo ,0,0,'L');
    $pdfVeiculo->Cell(0,5, $rodape ,0,1,'R');

    // Limpa o buffer de saída
    ob_end_clean();

    // Saída do arquivo PDF
    $pdfVeiculo->Output();
?>