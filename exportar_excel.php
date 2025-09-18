<?php
require 'vendor/autoload.php';
include("conexao.php");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Criar planilha
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Buscar todos os dados
$sql = "SELECT * FROM itens";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    // Pega os nomes das colunas dinamicamente
    $colunas = array_keys($result->fetch_assoc());

    // Reposiciona o ponteiro (porque fetch_assoc já consumiu 1 linha)
    $result->data_seek(0);

    // Cabeçalhos na primeira linha
    $colIndex = 1;
    foreach ($colunas as $coluna) {
        $sheet->setCellValueByColumnAndRow($colIndex, 1, ucfirst($coluna));
        $colIndex++;
    }

    // Dados
    $linha = 2;
    while ($row = $result->fetch_assoc()) {
        $colIndex = 1;
        foreach ($colunas as $coluna) {
            $sheet->setCellValueByColumnAndRow($colIndex, $linha, $row[$coluna]);
            $colIndex++;
        }
        $linha++;
    }

    // Autoajustar largura das colunas
    foreach (range(1, count($colunas)) as $col) {
        $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
    }
}

// Criar arquivo Excel
$writer = new Xlsx($spreadsheet);

// Forçar download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="itens.xlsx"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
?>
