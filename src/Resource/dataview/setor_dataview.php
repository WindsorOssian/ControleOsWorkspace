<?php

include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Src\Controller\SetorCTRL;
use Src\VO\SetorVO;

$ctrl = new SetorCTRL();

// if(isset($_POST['btn_cadastrar']))
// {
//     $vo = new SetorVO(); // Recolhe informação

//     $vo->setNomeSetor($_POST['nomesetor']); // Primeiro pega do VO e coloca o name que definiu na página
//     // Já que não tem mais informação para pegar, passamos para próxima parte

//     $ret = $ctrl->CadastrarSetor($vo);
//     // O $ret vai receber o retorno de CadastrarSetor passando o $vo para lá

// }

if (isset($_POST['consultar_setor'])) {

    $setores = $ctrl->ConsultarSetorCTRL();

?>
    <select class="form-control" name="setor" id="setor">
        <option value="">Selecione</option>
        <?php foreach ($setores as $item) { ?>

            <option value="<?= $item['id'] ?>"><?= $item['nome_setor'] ?></option>

        <?php } ?>

    </select>

<?php } ?>


