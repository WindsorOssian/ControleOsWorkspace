<?php

include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Src\Controller\SetorCTRL;
use Src\VO\SetorVO;

$ctrl = new SetorCTRL();


if (isset($_POST['consultar_setor'])) {

    $setores = $ctrl->ConsultarSetorCTRL();

?>
    <table class="table table-hover table-bordered table-striped"> <!-- Configura a tabela, altera as cores das linhas (Cinza e outra Branca) e configura para escurecer mais quando passar o mouse em cima da linha-->
        <thead>
            <tr>
                <th>Tipos de setores</th>
                <th>Ação</th>

            </tr>
        </thead>
        <tbody>
            <?php foreach ($setores as $item) { ?>
                <tr>
                    <td><?= $item['nome_setor'] ?></td>
                    <td>
                        <a href="#" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#alterar-setor" onclick="CarregarSetor('<?= $item['id'] ?>', '<?= $item['nome_setor'] ?>')">Alterar</a> <!-- Segue a ordem do bando de dados e o nome lá -->
                        <a href="#" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#modal-excluir" onclick="CarregarExcluir('<?= $item['id'] ?>', '<?= $item['nome_setor'] ?>')">Excluir</a>

                    </td>


                </tr>
            <?php } ?>
        </tbody>
    </table>

<?php } else if (isset($_POST['btn_cadastrar'])) {

    $vo = new SetorVO();

    $vo->setNomeSetor(($_POST['nome_setor']));

    $ret = $ctrl->CadastrarSetorCTRL($vo);

    if ($_POST['btn_cadastrar'] == 'ajx')
        echo $ret;
} else if (isset($_POST['btn_alterar'])) {
    $vo = new SetorVO();

    $vo->setNomeSetor($_POST['setor_alterar']);
    $vo->setId($_POST['id_alterar']);

    $ret = $ctrl->AlterarSetorCTRL($vo);

    if ($_POST['btn_alterar'] == 'ajx')
        echo $ret;
} else if (isset($_POST['btn_excluir'])) {
    $vo = new SetorVO;
    $vo->setId($_POST['id_excluir']);
    $ret = $ctrl->ExcluirSetorCTRL($vo);

    if ($_POST['btn_excluir'] == 'ajx')
        echo $ret;

} else if (isset($_POST['consultar_setores'])) {
    // Isso controla os itens do alocar
    $setores = $ctrl->ConsultarSetorCTRL();

?>
    <select name="setor" id="setor" class="form-control obg">
        <option value="">Selecione...</option>
        <?php foreach ($setores as $item) { ?>
            <option value="<?= $item['id'] ?>"><?= $item['nome_setor'] ?></option>
        <?php } ?>
    </select>
<?php }
