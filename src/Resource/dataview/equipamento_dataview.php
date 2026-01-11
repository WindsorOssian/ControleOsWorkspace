<?php

use Src\Controller\EquipamentoCTRL;
use Src\Controller\TipoEquipamentoCTRL;
use Src\Controller\ModeloEquipamentoCTRL;
use Src\Public\Util;
use Src\VO\AlocarVO;
use Src\VO\EquipamentoVO;

include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

$ctrl = new EquipamentoCTRL; // Deixa controle global

// 🔑 DEFINIÇÃO DO SEGREDO (SALT)
// Esta chave deve ser a mesma usada em todos os locais onde o token é gerado/validado.
// Para melhor segurança, defina esta variável em um arquivo de configuração global.
$segredo = 'Batata_Assada_123';
//------------------------------
// Fim do bloco de definição do segredo

if (isset($_POST['btn_gravar']) && $_POST['btn_gravar'] == 'cadastrar') {

    $vo = new EquipamentoVO; // Os parenteses fica opcional somente aqui
    // Os parenteses se chamam construtor

    // Os itens são realizados com base os itens solicitados na página.
    $vo->setIdentificacao($_POST['identificacao']);
    $vo->setTipo(intval($_POST['tipo']));
    $vo->setModelo((int)$_POST['modelo']);
    $vo->setDescricao($_POST['descricao']);

    $ret = $ctrl->CadastrarEquipamentoCTRL($vo);

    if ($_POST['btn_gravar'] == 'cadastrar')
        echo $ret;
} else if (isset($_POST['carregar_tipos'])) {
    // Invés de fazer isso, pode fazer o exemplo abaixo
    // $ctrl_tipo = new TipoEquipamentoCTRL;
    // $tipos = $ctrl_tipo

    // Nesse caso já cria o objeto e usa ele, logo em seguida chama a função
    $tipos = (new TipoEquipamentoCTRL)->ConsultarTipoEquipamentoCTRL();

    $tipo_id = isset($_POST['tipo_id']) ? $_POST['tipo_id'] : '';

    // $id_tipo = isset($titulo) ? ($titulo == ESTADO_TELA_ALTERAR ? $equipamento['tipo_id'] : '') : '';   um teste mais ou menos, nao deu certo

?>

    <select name="tipo" id="tipo" class="form-control obg">
        <option value="">Selecione</option> <!-- <- aqui a opção vazia -->
        <?php foreach ($tipos as $item) { ?>
            <option <?= $tipo_id == $item['id'] ? 'selected' : '' ?> value="<?= $item['id'] ?>"><?= $item['nome_tipo'] ?></option>
        <?php } ?>
    </select>

<?php } else if (isset($_POST['carregar_modelos'])) {

    $modelos = (new ModeloEquipamentoCTRL)->ConsultarModeloCTRL();

    $modelo_id = isset($_POST['modelo_id']) ? $_POST['modelo_id'] : '';

?>

    <select name="modelo" id="modelo" class="form-control obg">
        <option value="">Selecione</option>
        <?php foreach ($modelos as $item) { ?>
            <option <?= $modelo_id == $item['id'] ? 'selected' : '' ?> value="<?= $item['id'] ?>"><?= $item['nome_modelo'] ?></option>
        <?php } ?>

    </select>

<?php } else if (isset($_POST['filtrar_equipamentos'])) {

    $tipoId = $_POST['tipo'];
    $modeloId = $_POST['modelo'];

    $equipamentos = $ctrl->FiltrarEquipamentoCTRL($tipoId, $modeloId);

?>

    <table class="table table-hover table-bordered table-striped"><!-- Configura a tabela -->
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Modelo</th>
                <th>Identificação</th>
                <th>Descrição</th>
                <th>Situação</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>

            <?php foreach ($equipamentos as $item) {
                // Porque eu preciso colocar isso aqui ?
                if ($item['esta_alocado'] == 1 && $item['situacao'] == SITUACAO_ATIVO) {
                    $item['situacao'] = SITUACAO_ATIVO_E_ALOCADO;
                } 
                
                // 🔑 INÍCIO: CÁLCULO E GERAÇÃO DO TOKEN PARA O LINK
                $id_equipamento = $item['equipamento_id'];
                $token_gerado = md5($id_equipamento . $segredo); 
                // 🔑 FIM: CÁLCULO E GERAÇÃO DO TOKEN
                
                
                ?>
                <tr>
                    <td><?= $item['nome_tipo'] ?></td>
                    <td><?= $item['nome_modelo'] ?></td>
                    <td><?= $item['identificacao'] ?></td>
                    <td><?= $item['descricao'] ?></td>
                    <td><?= Util::MostrarSituacao($item['situacao']) ?></td>
                    <td>
                        <!-- <button class="btn btn-warning btn-xs" name="btn_alterar">Alterar</button> -->
                        <!-- <button class="btn btn-danger btn-xs" name="btn_excluir">Excluir</button> -->
                        <!-- a href="equipamento.php?id={abrephp} $item['equipamento_id'] ?>" -->
                        <a href="equipamento.php?id=<?= $item['equipamento_id'] ?>&token=<?= $token_gerado ?>" class="btn btn-warning btn-xs" name="btn_alterar">Alterar</a>

                        <?php if ($item['esta_alocado'] == 0 && $item['situacao'] != SITUACAO_DESCARTADO) { ?>
                            <a href="#" data-toggle="modal" data-target="#modal-descarte" onclick="CarregarDescarte('<?= $item['equipamento_id'] ?>', '<?= $item['nome_tipo'] . ' / ' . $item['nome_modelo'] . ' / ' . $item['identificacao'] ?>')" class="btn btn-danger btn-xs" name="btn_excluir">Descarte</a>
                        <?php } else if ($item['situacao'] == SITUACAO_DESCARTADO) { ?>

                            <a href="#" data-toggle="modal" data-target="#modal-descarteinfo" onclick="CarregarDescarteInfo('<?= $item['data_descarte'] ?>', '<?= $item['nome_tipo'] . ' / ' . $item['nome_modelo'] . ' / ' . $item['identificacao'] ?>', '<?= $item['motivo_descarte'] ?>')" class="btn btn-descarte-info btn-xs" name="btn_excluir">Dados descarte</a>

                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

<?php } else if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // 1️⃣ Verifica ID primeiro
    if (empty($id) || !is_numeric($id)) {
        Util::ChamarPagina('consultar_equipamento');
        exit;
    }

    // ==============================================================
    // 🔒 INÍCIO DA PROTEÇÃO CONTRA ALTERAÇÃO DE URL (TOKEN/HASH)
    // ==============================================================

    $token_recebido = $_GET['token'] ?? null;
    $token_esperado = md5($id . $segredo); // Calcula o hash esperado


    // Se não veio token ou se o token não bate com o ID recebido (ID foi alterado)
    if (empty($token_recebido) || $token_recebido !== $token_esperado) {
        Util::ChamarPagina('consultar_equipamento');
        exit;
    }
    // ==============================================================
    // FIM DA PROTEÇÃO
    // ==============================================================


    // ❌ Se ID estiver vazio
    // if (empty($id)) {
    //     Util::ChamarPagina('consultar_equipamento');
        
    // }

    // // ❌ Se ID não for numérico
    // if (!is_numeric($id)) {
    //     Util::ChamarPagina('consultar_equipamento');
    // }

    $equipamento = $ctrl->DetalharEquipamentoCTRL($_GET['id']);
    // $equipamento recebe aquilo que está vindo do $ctrl, detalharequipamentoctrl passando o que está chegando via get no id

    if (empty($equipamento))
        Util::ChamarPagina('consultar_equipamento'); // Se ele estiver vazio vai voltar para tela de consultar_equipamento
    // Quando ele retorna é um array, quando não retorna uma string

    // ❌ Bloquear alterações em IDs específicos (opcional)
    // if ($id != $equipamento['id']) {
    //     Util::ChamarPagina('consultar_equipamento');
    // }

} else if (isset($_POST['btn_gravar']) && $_POST['btn_gravar'] == 'alterar') {

    $vo = new EquipamentoVO;

    $vo->setId($_POST['id_equipamento']); // Coloque os itens dentro do '' igual aos equipamento_ajax.js
    $vo->setIdentificacao($_POST['identificacao']);
    $vo->setTipo(intval($_POST['tipo']));
    $vo->setModelo((int)$_POST['modelo']);
    $vo->setDescricao($_POST['descricao']);

    $ret = $ctrl->AlterarEquipamentoCTRL($vo);

    if ($_POST['btn_gravar'] == 'alterar')
        echo $ret;
} else if (isset($_POST['btn_excluir']) && $_POST['btn_excluir'] == 'excluir') { // O botão passa para o ajax assim btn_excluir:

    $vo = new EquipamentoVO;

    $vo->setId($_POST['id_equipamento']); // // O id passa para o ajax assim id_equipamento:

    $ret = $ctrl->ExcluirEquipamentoCTRL($vo);

    echo $ret;
} else if (isset($_POST['btn_descarte'])) {

    $vo = new EquipamentoVO();

    $vo->setId($_POST['id_equipamento']);

    $vo->setMotivoDescarte($_POST['motivo_descarte']);

    $vo->setDataDescarte($_POST['data_descarte']);

    $ret = $ctrl->DescartarEquipamentoCTRL($vo);

    echo $ret;
} else if (isset($_POST['carregar_equipamentos_nao_alocados'])) { // O equipamento_id é o que está na função do SELECIONAR_EQUIPAMENTO_NAO_ALOCADOS do arquivo EQUIPAMENTO_SQL.PHP

    $equipamentos = $ctrl->SelecionarEquipamentoNaoAlocadosCTRL();
?>

    <select class="form-control obg">
        <option value="">Selecione...</option>
        <?php foreach ($equipamentos as $item) { ?>
            <option value="<?= $item['equipamento_id'] ?>"><?= 'Identificação: ' . $item['identificacao'] . '/' . $item['nome_tipo'] . '/' . $item['nome_modelo'] ?></option>
        <?php } ?>

    </select>

<?php } else if (isset($_POST['alocar_equipamento'])) {

    $vo = new AlocarVO();

    $vo->setIdEquipamento($_POST['id_equipamento']);
    $vo->setIdSetor($_POST['id_setor']);

    $ret = $ctrl->AlocarEquipamentoCTRL($vo);

    echo $ret;
} else if (isset($_POST['filtrar_equipamentos_alocados'])) {

    $equipamentos = $ctrl->ListarEquipamentosAlocadosSetorCTRL($_POST['id_setor']); ?>


    <table id="tableResult" class="table table-hover table-bordered table-striped"> <!-- Configura a tabela, altera as cores das linhas (Cinza e outra Branca) e configura para escurecer mais quando passar o mouse em cima da linha-->
        <thead>
            <tr>
                <th>Equipamento</th>
                <th>Alocação em</th>
                <th>Ação</th>

            </tr>
        </thead>
        <tbody>
            <?php foreach ($equipamentos as $item) { ?>
                <tr>
                    <td><?= 'Identificação: ' . $item['identificacao'] . '/' . $item['nome_tipo'] . '/' . $item['nome_modelo'] ?></td>
                    <td><?= date('d/m/Y', strtotime($item['data_alocar'])) ?></td>
                    <td>
                        <a href="#" data-toggle="modal" data-target="#modal-excluir" onclick="CarregarExcluir('<?= $item['alocar_id'] ?>', '<?= 'Identificação: ' . $item['identificacao'] . '/' . $item['nome_tipo'] . '/' . $item['nome_modelo'] ?>')" class="btn btn-danger btn-xs">Remover do setor</a>
                    </td>


                </tr>
            <?php } ?>
        </tbody>
    </table>



<?php } else if (isset($_POST['btn_excluir']) && $_POST['btn_excluir'] == 'remover_equipamento') {

    $vo = new AlocarVO();

    $vo->setId($_POST['id_equipamento']);

    $ret = $ctrl->RemoverEquipamentoSetorCTRL($vo);

    echo $ret;
}
