<?php

include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Src\Controller\SetorCTRL;
use Src\Controller\UsuarioCTRL;
use Src\Public\Util;
use Src\VO\UsuarioVO;
use Src\VO\TecnicoVO;
use Src\VO\FuncionarioVO;

$ctrl = new UsuarioCTRL;

// 🔑 SEGREDO DO TOKEN -------------------------------------
$segredo = 'Batata_Assada_123';
// 🔑 SEGREDO DO TOKEN -------------------------------------

if (isset($_POST['verificar_email_duplicado'])) {

    echo $ctrl->VerificarEmailDuplicadoCTRL($_POST['email']);
} else if (isset($_POST['btn_cadastrar'])) {

    switch ($_POST['tipo']) {

        case USUARIO_ADM:
            $vo = new UsuarioVO;

            break;

        case USUARIO_TECNICO:
            $vo = new TecnicoVO;

            // No caso do técnico 
            $vo->setNomeEmpresa($_POST['nome_empresa']);

            break;

        case USUARIO_FUNCIONARIO:
            $vo = new FuncionarioVO;

            // No caso do funcionário
            $vo->setIdSetor($_POST['setor']);

            break;
    }

    // Dados do Usuário
    $vo->setTipo($_POST['tipo']);
    $vo->setNome($_POST['nome']);
    $vo->setEmail($_POST['email']);
    $vo->setCpf($_POST['cpf']);
    $vo->setTelefone($_POST['telefone']);

    // Dados do endereço
    $vo->setRua($_POST['rua']);
    $vo->setBairro($_POST['bairro']);
    $vo->setCEP($_POST['cep']);
    $vo->setCidade($_POST['cidade']);
    $vo->setEstado($_POST['estado']);

    $ret = $ctrl->CadastrarUsuarioCTRL($vo);
    echo $ret;
}
// Verifica se o botão 'filtrar_usuario' foi clicado no formulário (ou seja, se existe no $_POST)
// Isso indica que o usuário quer fazer uma busca pelo nome
else if (isset($_POST['filtrar_usuario'])) {
    // Chama o método FiltrarUsuarioCTRL do Controller, passando como parâmetro o valor digitado no campo 'nome_filtro'
    // Esse valor vem do formulário HTML (input name="nome_filtro")
    // O Controller repassa esse nome para o Model, que consulta o banco de dados e retorna os resultados
    // Os resultados (array de usuários) são armazenados na variável $usuarios_encotrados
    $usuarios_encotrados = $ctrl->FiltrarUsuarioCTRL($_POST['nome_filtro']);

    if (count($usuarios_encotrados) == 0) // Verifica se o usuario existe e executa uma mensagem
        echo 0;
    else {

?>

        <!-- Fechamos o PHP para trazer o html, tivemos até que trocar a forma de comentar  -->
        <table class="table table-hover table-bordered table-striped"><!-- Configura a tabela -->
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Ação</th>
                    <th>Situação</th>
                </tr>
            </thead>
            <tbody>
                <!-- Faça um laço de repetição na tr porque nela que temos o resultado para renderizar -->
                <?php

                $situacao = 0;

                // Para cada usuário encontrado no array $usuarios_encotrados (vindo do Controller)
                foreach ($usuarios_encotrados as $item) {
                    // Pega o status atual do usuário (1 = ativo, 0 = inativo)
                    $situacao =  $item['status_usuario'];

                    // 🔑 GERAR TOKEN ----------------
                    $id = $item['id'];
                    $token = md5($id . $segredo);
                    // 🔑 GERAR TOKEN ----------------
                ?>
                    <tr>
                        <!-- Nome do usuário -->
                        <td><?= $item['nome_usuario'] ?></td>

                        <!-- Tipo do usuário exibido de forma amigável (ex: Admin, Técnico, Funcionário) -->
                        <!-- Util::MostrarTipoUsuario() é um método que converte o número para texto -->
                        <td><?= Util::MostrarTipoUsuario($item['tipo_usuario']) ?></td> <!-- Nesse caso vamos fazer uma método na Util para que apareça o tipo do usuário sem ser números definidos para adm, tec ou func. -->

                        <!-- Botão de alterar (Não tem função ainda) -->
                        <td><a href="alterar_usuario.php?cod=<?= $id ?>&token=<?= $token ?>" class="btn btn-warning btn-xs">Alterar</a></td>

                        <!-- Switch de ativar/inativar usuário -->
                        <td>

                            <div class="custom-control custom-switch custom-switch-<?= $situacao == SITUACAO_ATIVO ? 'on' : 'off' ?>-danger custom-switch-<?= $situacao == SITUACAO_ATIVO ? 'off' : 'on' ?>-success">

                                <!-- Quando clicar no switch, chama a função JS passando o ID e status -->
                                <input onclick="AlterarStatusUsuario('<?= $item['id'] ?>','<?= $situacao ?>')" type="checkbox" class="custom-control-input" id="customSwitch<?= $item['id'] ?>">

                                <!-- Rótulo do switch (ex: Ativo / Inativo), formatado com função Util -->
                                <label class="custom-control-label" for="customSwitch<?= $item['id'] ?>"><?= Util::MostrarSituacao($item['status_usuario']) ?></label>

                            </div>

                        </td>

                    </tr>
                <?php } ?>
            </tbody>
        </table>

<?php }
} else if (isset($_POST['alterar_status_usuario'])) {

    session_start(); // Inicia a sessão para acessar o ID do usuário logado

    $idLogado = $_SESSION['cod'];
    $idAlterar = $_POST['id_user'];

    // Impede que o usuário altere o próprio status
    if ($idLogado == $idAlterar) {
        echo -12; // Código de erro para "não pode alterar próprio status"
        exit;
    }


    $vo = new UsuarioVO();

    $vo->setId($_POST['id_user']);

    $vo->setStatus($_POST['status_user']);

    echo $ctrl->AlterarStatusCTRL($vo);
} else if (isset($_GET['cod'])) {
    // Verifica se foi passado um parâmetro "cod" pela URL (GET) e se ele é numérico.
    // Exemplo de URL válida: pagina.php?cod=5  (certo)
    // Exemplo de URL válida: pagina.php?cod=0 ou pagina.php?cod=vazio  (errado)
    // Isso garante que estamos lidando com um possível ID de usuário válido.

    // Chama o método da controller para buscar os dados do usuário com o ID passado na URL.
    // Esse método retorna:
    // - Um array associativo com os dados do usuário, se o ID for válido e encontrado.
    // - Um array vazio, se o ID for válido, mas não encontrou nenhum usuário.
    // - Um valor inteiro (0), se o ID for inválido (vazio, zero ou negativo).

    // 1️⃣ Recebe o ID
    $id = $_GET['cod'];

    // 2️⃣ Valida o ID
    if (empty($id) || !is_numeric($id)) {
        Util::ChamarPagina('consultar_usuario');
        exit;
    }

    // 3️⃣ Recebe token
    $token_recebido = $_GET['token'] ?? null;

    // 4️⃣ Gera o token esperado (igual ao da listagem)
    $token_esperado = md5($id . $segredo);

    // 5️⃣ Se token estiver errado → expulsa
    if (empty($token_recebido) || $token_recebido !== $token_esperado) {
        Util::ChamarPagina('consultar_usuario');
        exit;
    }

    // $dados = $ctrl->DetalharUsuarioCTRL($_GET['cod']);
    // 6️⃣ Busca dados do usuário
    $dados = $ctrl->DetalharUsuarioCTRL($id);

    // NOVO CÓDIGO TEMPORÁRIO PARA DEBUG:
    // echo 'ID do Usuário Editado (PHP): ' . $dados['usuario_id'] . '<br>';
    // echo 'ID do Endereço (PHP): ' . $dados['endereco_id'] . '<br>';
    // ...

    // 7️⃣ Se não retornou array OU veio vazio → expulsa
    // Verifica se o resultado NÃO é um array (ou seja, veio um número como 0) OU se o array está vazio.
    // Isso indica que o ID não é válido OU que não foi encontrado nenhum usuário com esse ID.
    if (!is_array($dados) || empty($dados)) {
        Util::ChamarPagina('consultar_usuario'); // Redireciona de volta para a tela de consulta/listagem de usuários
        exit;
    }

    // 8️⃣ Se for funcionário → carregar setores
    if ($dados['tipo_usuario'] == USUARIO_FUNCIONARIO)
        $setores = (new SetorCTRL)->ConsultarSetorCTRL();
} else if (isset($_POST['btn_alterar'])) {

    switch ($_POST['tipo']) {

        case USUARIO_ADM:
            $vo = new UsuarioVO;

            break;

        case USUARIO_TECNICO:
            $vo = new TecnicoVO;

            // No caso do técnico 
            $vo->setNomeEmpresa($_POST['nome_empresa']);

            break;

        case USUARIO_FUNCIONARIO:
            $vo = new FuncionarioVO;

            // No caso do funcionário
            $vo->setIdSetor($_POST['setor']);

            break;
    }

    // Dados do Usuário
    $vo->setId($_POST['cod_usuario']);
    $vo->setTipo($_POST['tipo']);
    $vo->setNome($_POST['nome']); // o nome do campo do formulário é 'nome' e vem como chave no ajax
    $vo->setEmail($_POST['email']);
    $vo->setCpf($_POST['cpf']);
    $vo->setTelefone($_POST['telefone']);

    // Dados do endereço
    $vo->setEnderecoId($_POST['cod_endereco']);
    $vo->setRua($_POST['rua']);
    $vo->setBairro($_POST['bairro']);
    $vo->setCEP($_POST['cep']);
    $vo->setCidade($_POST['cidade']);
    $vo->setEstado($_POST['estado']);

    // 🚨 2. VALIDAÇÃO DE DUPLICIDADE DO CPF AQUI! 🚨

    $cpf_a_validar = $vo->getCPF();
    $id_do_usuario = $vo->getID();

    // Chama o método da Controller que verifica o CPF, exceto o do próprio usuário.
    // Atenção: Esta função da Controller não precisa do VO aqui, pois ela mesma o cria 
    // e o configura (setCodLogado e setFuncaoErro) antes de chamar o Model, como combinamos.
    $ret_duplicidade = $ctrl->VerificarCPFDuplicadoEdicaoCTRL($cpf_a_validar, $id_do_usuario);

    // Se $ret_duplicidade for TRUE, o CPF já existe em outro usuário ou houve erro no banco.
    if ($ret_duplicidade === true) {
        // Usa o código de erro que o seu AJAX já usa para CPF duplicado.
        echo -9;
        exit; // Impede o restante do código (a alteração) de ser executado
    }

    $ret = $ctrl->AlterarUsuarioCTRL($vo);
    echo $ret;
} else if (isset($_POST['btn_logar'])) {

    $login = $_POST['login_usuario'];
    $senha = $_POST['senha_usuario'];

    $ret = $ctrl->ValidarLoginCTRL($login, $senha);
    // echo $ret;
} else if (isset($_POST['verificar_cpf'])) {

    echo $ctrl->VerificarCPFDuplicadoCTRL($_POST['cpf']);
} else if (isset($_POST['verificar_cpf_edicao'])) { // 🆕 NOVO: Bloco para verificação na edição

    $cpf = $_POST['cpf'];
    $id_usuario = $_POST['id_usuario'];

    // Chama o novo método do Controller que usa a nova lógica do Model (com exceção do ID)
    echo $ctrl->VerificarCPFDuplicadoEdicaoCTRL($cpf, $id_usuario);
} //-----------------------------------
// ------------------------------------
// Para mudar senha do admin
else if (isset($_POST['verificar_senha_atual'])) {

    session_start();

    echo $ctrl->VerificarSenhaAtualSessaoCTRL($_POST['senha']);
}
else if (isset($_POST['alterar_senha_atual'])) {

    session_start();

    echo $ctrl->AlterarSenhaSessaoCTRL($_POST['nova_senha']);
} 
// ------------------------------------
// Verificar EMAIL duplicado (edição)
else if (isset($_POST['verificar_email_edicao'])) {

    $email = $_POST['email'];
    $id_usuario = $_POST['id_usuario'];

    // Chama o método da Controller (com exceção do próprio usuário)
    echo $ctrl->VerificarEmailDuplicadoEdicaoCTRL($email, $id_usuario);
}

