<?php

include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Src\Controller\ModeloEquipamentoCTRL; // Checa os valores
use Src\VO\ModeloVO; // Objeto vo vagando nas camadas
// $vo = new ModeloVO(); Não temos a $vo como global porque não precisamos que ela seja criada ao entrar na página, além nisso não iriamos usa-la no consultar

$ctrl = new ModeloEquipamentoCTRL(); // CRIA UMA ÚNICA VEZ O CONTROLLER, disponível em todos os branches abaixo, se não criar aqui vai dar erro indefinido

if (isset($_POST['btn_gravar'])) {

    //Criar o VO
    $vo = new ModeloVO(); // Cria o objeto para ter acesso ao CadastrarModelo

    //Setar as informações de acordo o preenchimento dos campo
    $vo->setNomeModelo($_POST['tipomodelo']);

    //Passa a bola para frente, ou seja, cria o obj da controller desta página.
    // $ctrl = new ModeloEquipamentoCTRL(); // Essa linha pode ficar abaixo do new ModeloVO

    //Chama a função da CONTROLLER
    $ret = $ctrl->CadastrarModeloCTRL($vo); //Recebe o retorno

    // Para testar o retorno do $ret    echo $ret;
    // var_dump($vo) exit;   é o print do objeto
    // <pre> </pre> formata os prints dentro dele

    if ($_POST['btn_gravar'] == 'ajx')
        echo $ret;

} else if (isset($_POST['btn_alterar'])) {
    
    $vo = new ModeloVO();
    $vo->setNomeModelo($_POST['modelo_alterar']);
    $vo->setId($_POST['id_alterar']);
    $ret = $ctrl->AlterarModeloCTRL($vo);

    if ($_POST['btn_alterar'] == 'ajx')
        echo $ret;

} else if (isset($_POST['btn_excluir'])) {

    $vo = new ModeloVO();
    $vo->setId($_POST['id_excluir']);
    $ret = $ctrl->ExcluirModeloCTRL($vo);

    if ($_POST['btn_excluir'] == 'ajx')
        echo $ret;

} else if (isset($_POST['consultar_modelo'])) {

    $modelos = $ctrl->ConsultarModeloCTRL(); ?>

    <table class="table table-hover table-bordered table-striped"> <!-- Configura a tabela, altera as cores das linhas (Cinza e outra Branca) e configura para escurecer mais quando passar o mouse em cima da linha-->
        <thead>
            <tr>
                <th>Nome do Modelo</th>
                <th>Ação</th>

            </tr>
        </thead>
        <tbody>
            <?php foreach ($modelos as $item) { ?>
                <tr>
                    <td><?= $item['nome_modelo'] ?></td>
                    <td>
                        <a href="#" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#alterar-modelo" onclick="CarregarModeloEquipamento('<?= $item['id'] ?>','<?= $item['nome_modelo'] ?>')">Alterar</a> <!-- Segue a ordem do bando de dados e o nome lá -->
                        <a href="#" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#modal-excluir" onclick="CarregarExcluir('<?= $item['id'] ?>', '<?= $item['nome_modelo'] ?>')">Excluir</a>
                    </td>


                </tr>
            <?php } ?>
        </tbody>
    </table>





<?php } ?>