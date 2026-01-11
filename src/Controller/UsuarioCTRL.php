<?php

namespace Src\Controller;

use Src\VO\UsuarioVO;
use Src\Model\UsuarioMODEL;
use Src\Public\Util;

class UsuarioCTRL
{ // Tipar os itens que vierem

    private $model; // Restringir essa classe

    public function __construct() // tem a função de inicializar a propriedade  // garantindo que sempre que um objeto de TipoEquipamentoCTRL for criado, ele já tenha um objeto de TipoEquipamentoMODEL pronto para ser usado.
    {
        $this->model = new UsuarioMODEL;
    }

    public function AlterarSenhaCTRL(UsuarioVO $vo, bool $tem_sessao = true): int
    {

        if (empty($vo->getId()) || empty($vo->getSenha()))
            return 0;

        $vo->setSenha(Util::CriptografarSenhar($vo->getSenha()));
        $vo->setCodLogado($tem_sessao ? Util::CodigoLogado() : $vo->getId());
        $vo->setFuncaoErro(ALTERAR_SENHA_USUARIO);

        return $this->model->AlterarSenhaMODEL($vo);
    }

    public function VerificarSenhaCTRL(int $id, string $senha_digitada): int
    {
        $dados = $this->model->BuscarSenhaMODEL($id);

        if (empty($dados))
            return -1;

        else {
            $senha_hash = $dados['senha_usuario'];
            $ret = Util::VerificarSenha($senha_digitada, $senha_hash);

            return $ret ? 1 : -1;
        }
    }
    // Após isso vamos para o API no caso, se não fosse isso seria view

    public function VerificarEmailDuplicadoCTRL($email): bool
    {

        return $this->model->VerificarEmailDuplicadoMODEL($email);
    }

    // A controller é a regra de negócio, então aqui vamos criar a função que irá chamar a model
    // Essa função irá receber o CPF que queremos verificar se já existe ou não
    public function VerificarCPFDuplicadoCTRL(string $cpf): bool
    {
        return $this->model->VerificarCPFDuplicadoMODEL(Util::TirarCaracteresEspeciais($cpf));
    } // Agora vamos para a DataView, por a função da Model é comunicar com o banco de dados
    // Para testar se está vindo certo, podemos fazer um echo aqui e ver se está retornando true ou false, como por exemplo:
    // $ret = $this->model->VerificarCPFDuplicadoMODEL($cpf);
    // echo 'Retorno do CPF duplicado: ' . ($ret ? 'true' : 'false');
    // exit; ou seja, se estiver vindo true, significa que o CPF já existe no banco de dados, e false significa que não existe
    // Então irá aparecer no postman Retorno do CPF duplicado: true ou false
    // Depois de testar, podemos remover o echo e o exit, deixando só o return mesmo
    // Na tela durante o teste, podemos ver se está funcionando corretamente porque irá mostrar true ou false conforme o CPF


    // Método público chamado AlterarStatusCTRL
    // Recebe um objeto UsuarioVO com os dados do usuário que terá o status alterado
    // Retorna um inteiro (int): 1 para sucesso, -1 para erro
    public function AlterarStatusCTRL(UsuarioVO $vo): int
    {
        // Define a função onde o erro poderá ocorrer, útil para o log de erro (identificação)
        // ALTERAR_STATUS_USUARIO é uma constante com o nome da ação atual
        $vo->setFuncaoErro(ALTERAR_STATUS_USUARIO);

        // Inverte o status atual do usuário:
        // Se o status atual for ATIVO, muda para INATIVO
        // Se for INATIVO, muda para ATIVO
        // Verificamos se está ativo ou inativo
        $vo->setStatus($vo->getStatus() == SITUACAO_ATIVO ? SITUACAO_INATIVO : SITUACAO_ATIVO);

        // Chama o método da camada Model, que executa a alteração no banco de dados
        // Passa o objeto VO com o status já modificado
        // Se veio ativo, então pode inativar ao click, caso contrario, se vier inativo então pode ativar ao click
        return $this->model->AlterarStatusMODEL($vo);
    }


    public function CadastrarUsuarioCTRL($vo): int
    {
        // echo json_encode([
        //     'nome' => $vo->getNome(),
        //     'tipo' => $vo->getTipo(),
        //     'email' => $vo->getEmail(),
        //     'cpf' => $vo->getCPF(),
        //     'tel' => $vo->getTelefone(),
        //     'rua' => $vo->getRua(),
        //     'bairro' => $vo->getBairro(),
        //     'cep' => $vo->getCEP(),
        //     'cidade' => $vo->getCidade(),
        //     'estado' => $vo->getEstado(),
        // ]);
        // exit;

        // VALIDA AS PROPRIEDADE COMUM ENTRE TODOS OS TIPOS DE USUARIO
        if (
            empty($vo->getNome()) || empty($vo->getTipo()) || empty($vo->getEmail()) ||
            empty($vo->getCPF()) || empty($vo->getTelefone()) || empty($vo->getRua()) ||
            empty($vo->getBairro()) || empty($vo->getCEP()) || empty($vo->getCidade()) ||
            empty($vo->getEstado())

        ) {
            return 0;
        }

        // 🆕 NOVO: Validação para impedir números no nome
        // A expressão '/\d/' verifica a presença de qualquer dígito (0-9) no nome.
        if (preg_match('/[0-9]/', $vo->getNome())) {
            return -10; // Retorna o código de erro -10
        }
        // FIM NOVO

        // Impedir caracteres especiais no nome
        if (!preg_match('/^[a-zA-Z\s\'À-ÿ]+$/', $vo->getNome())) {
            return -11; // Retorna o código de erro -11 para caracteres inválidos
        }

        if ($vo->getTipo() == USUARIO_TECNICO && empty($vo->getNomeEmpresa()))
            return 0;

        if ($vo->getTipo() == USUARIO_FUNCIONARIO && empty($vo->getIdSetor()))
            return 0;


        // Setando o Status
        $vo->setStatus(SITUACAO_ATIVO);
        // Setando a senha criptografada
        $vo->setSenha(Util::CriptografarSenhar($vo->getCPF()));
        // Setando as propriedades de grava erro
        $vo->setFuncaoErro(CADASTRAR_USUARIO);
        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->CadastrarUsuarioMODEL($vo);
    }

    // Declara um método público chamado FiltrarUsuarioCTRL, que pertence a uma classe Controller
    // Ele recebe um parâmetro $nome (usado para filtrar usuários pelo nome)
    // O retorno do método será um array contendo os dados filtrados
    public function FiltrarUsuarioCTRL($nome): array
    {
        // Chama o método FiltrarUsuarioMODEL da camada Model (acessado pela propriedade $this->model)
        // Passa o nome recebido como parâmetro para a função do Model, que fará a consulta ao banco
        // O resultado (um array com os usuários encontrados) será retornado diretamente
        return $this->model->FiltrarUsuarioMODEL($nome);
    }

    // Método responsável por controlar a requisição de detalhamento de um usuário específico.
    // Verifica se o ID é válido antes de chamar o método do Model.
    // Retorna os dados detalhados do usuário ou 0 caso o ID seja inválido.
    public function DetalharUsuarioCTRL(int $id): array|int|bool // PQ array|int ? Pq pode retornar um array associativo (com os dados do usuário, vindo de fetch() ou um inteiro 0, caso o ID seja inválido.
    { // Colocamos array|int|bool para impedir erro em id vazio no postman (aparece "result": false)

        // Verifica se o ID está vazio ou menor ou igual a zero (o que seria inválido).
        // Isso evita chamadas incorretas ou falhas na consulta.
        if ($id == '' || $id <= 0)

            return 0; // Retorna 0 indicando que não é possível buscar o usuário

        // Se passou na validação, chama o método do Model que faz a consulta no banco,
        // e retorna os dados detalhados do usuário como um array associativo.
        return $this->model->DetalharUsuarioMODEL($id);
    }

    public function AlterarUsuarioCTRL($vo, bool $tem_sessao = true): int
    { // Se passamos o valor padrão como true, ele é verdadeiro e não precisamos colocar outro valor na dataview
        // Pois entende que um já esta definido como verdadeiro, se fosse só dois parâmetros, então no dataview iria esperar o segundo valor também ou seria sobrescrito
        // O valor poderia ser false também, o que importa é atribuir um valor ao segundo parâmetro, pois assim tira a obrigação de chamar ele
        // Modificamos a assinatura

        // VALIDA AS PROPRIEDADE COMUM ENTRE TODOS OS TIPOS DE USUARIO
        if (
            empty($vo->getNome()) || empty($vo->getEmail()) ||
            empty($vo->getCPF()) || empty($vo->getTelefone()) || empty($vo->getRua()) ||
            empty($vo->getBairro()) || empty($vo->getCEP()) || empty($vo->getCidade()) ||
            empty($vo->getEstado())

        ) {
            return 0;
        }

        // 🆕 NOVO: Validação para impedir números no nome
        // A expressão '/\d/' verifica a presença de qualquer dígito (0-9) no nome.
        if (preg_match('/[0-9]/', $vo->getNome())) {
            return -10; // Retorna o código de erro -10
        }
        // FIM NOVO

        // Impedir caracteres especiais no nome
        if (!preg_match('/^[a-zA-Z\s\'À-ÿ]+$/', $vo->getNome())) {
            return -11; // Retorna o código de erro -11 para caracteres inválidos
        }


        if ($vo->getTipo() == USUARIO_TECNICO && empty($vo->getNomeEmpresa()))
            return 0;



        // Setando as propriedades de grava erro
        $vo->setFuncaoErro(ALTERAR_USUARIO);

        // É o adm ? é, então vai pegar o código dele logado
        // É o adm ? não, então seria API vamo setar o getId do código logado
        $vo->setCodLogado($tem_sessao ? Util::CodigoLogado() : $vo->getId());
        // O getId não será recuperado por uma sessão e sim enviado por uma API via getId

        return $this->model->AlterarUsuarioMODEL($vo);
    }

    public function ValidarLoginCTRL(string $login, string $senha): int
    {


        if (empty($login) || empty($senha))
            return 0;

        $usuario = $this->model->ValidarLoginMODEL($login, SITUACAO_ATIVO);




        // Login não foi encontrado
        if (empty($usuario))
            return -8;
        if (!Util::VerificarSenha($senha, $usuario['senha_usuario']))
            return -8;
        $this->model->RegistrarLogAcesso($usuario['id']);

        Util::CriarSessao($usuario['id'], $usuario['nome_usuario']);

        // Util::ChamarPagina('inicial_adm');
        Util::ChamarPagina('http://localhost/ControleOs/src/View/adm/inicial_adm');

        // return 1;    
    }

    // O funcionario e o tecnico irão usar essa função
    public function ValidarLoginAPICtrl(string $login, string $senha): string | int
    {


        if (empty($login) || empty($senha))
            return 0;

        $usuario = $this->model->ValidarLoginMODEL($login, SITUACAO_ATIVO);

        // ALTERAMOS O SQL
        // ---------------

        // Login não foi encontrado
        if (empty($usuario))
            return -8;
        if (!Util::VerificarSenha($senha, $usuario['senha_usuario']))
            return -8;
        $this->model->RegistrarLogAcesso($usuario['id']);
        // o id pegamos la no usuario_sql
        $dados_usuario =
            [
                'cod_user' => $usuario['id'], // Usamos o cod_user na função CodigoLogado de funcoes.js em ControleOsFuncionario
                'nome' => $usuario['nome_usuario'],
                'cod_setor' => $usuario['setor_id']
            ];

        $token = Util::CreateTokenAuthentication($dados_usuario);

        return $token;
    }


    // Novo método para verificar CPF com exceção do próprio usuário (ao alterar)
    public function VerificarCPFDuplicadoEdicaoCTRL($cpf, $id_usuario)
    {
        // Verifica se os campos estão preenchidos, se não, pode retornar um erro
        if (empty($cpf) || empty($id_usuario)) {
            return 0; // Ou seu código de erro de campo vazio
        }

        // 🆕 INÍCIO DO AJUSTE: Cria o VO e define a função de erro na Controller
        $vo = new UsuarioVO();

        // Define a função de erro que a Model usará se houver exceção.
        // Usando -99, conforme combinado. (AQUI VERIFICAR_CPF_EDICAO é -99)
        $vo->setFuncaoErro(VERIFICAR_CPF_EDICAO);

        // 🚨 AJUSTE CHAVE: Define o código do usuário que está EXECUTANDO a ação (o ADM logado)
        $vo->setCodLogado(Util::CodigoLogado());

        // Passa o CPF e o ID separadamente (ou dentro do VO, mas vamos manter o padrão atual)
        return $this->model->VerificarCPFDuplicadoEdicaoMODEL($cpf, $id_usuario, $vo);
        // 🆕 FIM DO AJUSTE
    }


    //-------------------------------------------------------------------
    // Novo método para verificar EMAIL com exceção do próprio usuário (ao alterar)
    public function VerificarEmailDuplicadoEdicaoCTRL($email, $id_usuario)
    {
        // Verifica se os campos estão preenchidos
        if (empty($email) || empty($id_usuario)) {
            return 0; // campo vazio → não bloqueia
        }

        // 🆕 Cria o VO
        $vo = new UsuarioVO();

        // Define a função de erro específica desta validação
        // Exemplo: VERIFICAR_EMAIL_EDICAO
        $vo->setFuncaoErro(VERIFICAR_EMAIL_EDICAO);

        // Define o usuário que está executando a ação (ADM logado)
        $vo->setCodLogado(Util::CodigoLogado());

        // Chama a Model espelhada
        return $this->model->VerificarEmailDuplicadoEdicaoMODEL(
            $email,
            $id_usuario,
            $vo
        );
    }
















    // ---------- para alterar senho do adm logado -----------------


    public function ProcessarRequisicao()
    {
        if (isset($_POST['verificar_senha_atual'])) {
            session_start();
            echo $this->VerificarSenhaAtualSessaoCTRL($_POST['senha']);
        } else if (isset($_POST['alterar_senha_atual'])) {
            session_start();
            echo $this->AlterarSenhaSessaoCTRL($_POST['nova_senha']);
        }
    }


    //-------------------------------------------------------------------
    // Para nova senha do adm -------------------------------------------

    public function VerificarSenhaAtualSessaoCTRL(string $senha_digitada): int
    {
        if (empty($senha_digitada))
            return 0;

        $id = Util::CodigoLogado();

        $ret = $this->VerificarSenhaCTRL($id, $senha_digitada);

        // Se não conferiu, retorna código específico
        return $ret == 1 ? 1 : -19;
    }

    public function AlterarSenhaSessaoCTRL(string $nova_senha): int
    {
        if (empty($nova_senha))
            return 0;

        // 🔹 Regra de negócio: tamanho mínimo
        if (strlen($nova_senha) < 6) {
            return -20;
        }

        $id = Util::CodigoLogado();

        // 🔹 Buscar senha atual no banco
        $dados = $this->model->BuscarSenhaMODEL($id);
        if (empty($dados)) {
            return -1;
        }

        // $senhaAtualHash = $dados['senha_usuario'];

        // // 🔹 Nova senha não pode ser igual à atual
        // if (Util::VerificarSenha($nova_senha, $senhaAtualHash)) {
        //     return -22;
        // }

        // 🔹 Se passou em tudo, altera
        $vo = new UsuarioVO();
        $vo->setId($id);
        $vo->setSenha($nova_senha);

        return $this->AlterarSenhaCTRL($vo, true);
    }
}
