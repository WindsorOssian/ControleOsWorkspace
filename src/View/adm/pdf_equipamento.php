<?php

use Src\Public\Util; // Preciso importar o Util aqui para usar a função MostrarSituacao
use Src\Controller\EquipamentoCTRL;

include_once dirname(__DIR__, 2) . '/Resource/dataview/gerador_pdf_dataview.php'; // Por que aqui é 2? Porque estou em View/adm/pdf_equipamento.php, mas como o autoload.php está em vendor, preciso voltar 3 níveis para chegar lá e o DIR representa o nome do diretório atual que é o view/adm, todas as pastas estão no src então preciso voltar 2 níveis para chegar em src e depois entrar em Resource/dataview


if (isset($_POST['btn_pdf'])) {


    $tipo_filtro = $_POST['tipo'];
    $modelo_filtro = $_POST['modelo'];

    $equipamentos = (new EquipamentoCTRL)->FiltrarEquipamentoCTRL($tipo_filtro, $modelo_filtro);

    $cabecalho = "<center><h2>Equipamentos encontrados</h2></center><hr>";

    $table_inicial = "<style>
                    .quebra-texto {
                        word-wrap: break-word; /* Para navegadores antigos */
                        overflow-wrap: break-word; /* Padrão moderno */
                    }
                    /* Opcional: Garante que a tabela use o layout fixo */
                    table {
                        table-layout: fixed;
                    }
                      </style>
                    <table width='100%' border='1' cellspacing='0' cellpadding='5'>
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Modelo</th>
                                <th>Identificação</th>
                                <th>Descrição</th>
                                <th>Situação</th>
                            </tr>
                        </thead>
                        <tbody>";
    $table_data = "";
    
    foreach ($equipamentos as $item) {

        if ($item['esta_alocado'] == 1 && $item['situacao'] == SITUACAO_ATIVO) {
            $item['situacao'] = SITUACAO_ATIVO_E_ALOCADO;
        }

        $table_data .= "<tr>
                            <td>" . $item['nome_tipo'] . "</td>
                            <td>" . $item['nome_modelo'] . "</td>
                            <td class='quebra-texto'>" . $item['identificacao'] . "</td>
                            <td class='quebra-texto'>" . $item['descricao'] . "</td>
                            <td>" . Util::MostrarSituacao($item['situacao']) . "</td>
                       </tr>";
    }
    $table_data .= '</tbody></table>';

    $resultado = $cabecalho . $table_inicial . $table_data;

    // Na linha "<table width='100%' border='1' cellspacing='0' cellpadding='5'>" eu coloquei border='1' para aparecer a borda da tabela no PDF, sem isso não aparece a borda o cellspacing e cellpadding são para espaçamento das células e não ficarem grudadas; O cellspacing é o espaçamento entre as células e o cellpadding é o espaçamento interno da célula o que quer dizer o espaço entre o texto e a borda da célula  
    // // Veio da biblioteca Dompdf o README.md
    // // reference the Dompdf namespace
    // use Dompdf\Dompdf;

    // // instantiate and use the dompdf class
    // $dompdf = new Dompdf();
    $dompdf->loadHtml($resultado);

    // (Optional) Setup the paper size and orientation
    $dompdf->setPaper('A4', 'landscape');

    // Render the HTML as PDF
    $dompdf->render();

    // Output the generated PDF to Browser
    $dompdf->stream();
}
