<?php

include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Src\Controller\TipoEquipamentoCTRL;
use Src\VO\TipoVO;

$ctrl = new TipoEquipamentoCTRL();
// Melhor deixar global, pois será usada em varios projetos

// $tipos_equipamentos = $ctrl->ConsultarTipoEquipamentoCTRL(); Se vc faz a consulta antes não aparece os dados atualizados após o click

if (isset($_POST['btn_gravar'])) {

    //Criar o VO
    $vo = new TipoVO();

    //Setar as informações de acordo o preenchimento dos campo
    $vo->setNomeTipo($_POST['tipoequipamento']);

    // //Passa a bola para frente, ou seja, cria o obj da controller desta página.
    // $ctrl = new TipoEquipamentoCTRL();

    //Chama a função da CONTROLLER
    $ret = $ctrl->CadastrarTipoEquipamentoCTRL($vo); //Recebe o retorno

    if ($_POST['btn_gravar'] == 'ajx')
        echo $ret; 



} else if (isset($_POST['btn_alterar'])) {
    $vo = new TipoVO();

    $vo->setNomeTipo($_POST['tipo_alterar']);

    $vo->setId($_POST['id_alterar']);

    $ret = $ctrl->AlterarTipoEquipamentoCTRL($vo);

    if ($_POST['btn_alterar'] == 'ajx') // Teste para verificar se ele foi feito por ajax
        echo $ret; // altput



} else if (isset($_POST['btn_excluir'])) {
    $vo = new TipoVO();

    $vo->setId($_POST['id_excluir']);

    $ret = $ctrl->ExcluirTipoEquipamentoCTRL($vo);

    if ($_POST['btn_excluir'] == 'ajx')
        echo $ret; // altput



} else if (isset($_POST['consultar_tipo'])) {

    $tipos_equipamentos = $ctrl->ConsultarTipoEquipamentoCTRL();


?> <!-- Fecha o php para poder colar o html, nesse momento ele está incluso no else if -->

    <table class="table table-hover table-bordered table-striped"> <!-- Configura a tabela, altera as cores das linhas (Cinza e outra Branca) e configura para escurecer mais quando passar o mouse em cima da linha-->
        <thead>
            <tr>
                <th>Nome de equipamento</th>
                <th>Ação</th>

            </tr>
        </thead>
        <tbody>
            <?php for ($i = 0; $i < count($tipos_equipamentos); $i++) { ?>
                <tr>
                    <td><?= $tipos_equipamentos[$i]['nome_tipo'] ?></td>
                    <td>
                        <a href="#" data-toggle="modal" data-target="#alterar-tipo" class="btn btn-warning btn-xs" onclick="CarregarTipoEquipamento('<?= $tipos_equipamentos[$i]['id'] ?>','<?= $tipos_equipamentos[$i]['nome_tipo'] ?>')">Alterar</a>
                        <a href="#" data-toggle="modal" data-target="#modal-excluir" class="btn btn-danger btn-xs" onclick="CarregarExcluir('<?= $tipos_equipamentos[$i]['id'] ?>', '<?= $tipos_equipamentos[$i]['nome_tipo'] ?>' )">Excluir</a>
                    </td>

                </tr>
            <?php } ?>
        </tbody>
    </table>


<?php } ?>