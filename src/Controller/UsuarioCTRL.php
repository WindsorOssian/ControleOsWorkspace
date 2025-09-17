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

        if(empty($vo->getId()) || empty($vo->getSenha()))
            return 0;

        $vo->setSenha(Util::CriptografarSenhar($vo->getSenha()));
        $vo->setCodLogado($tem_sessao ? Util::CodigoLogado() : $vo->getId());
        $vo->setFuncaoErro(ALTERAR_SENHA_USUARIO);

        return $this->model->AlterarSenhaMODEL($vo);

    }

    public function VerificarSenhaCTRL(int $id, string $senha_digitada): int
    {
        $dados = $this->model->BuscarSenhaMODEL($id);

        if(empty($dados))
            return -1;

        else{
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

        // VALIDA AS PROPRIEDADE COMUM ENTRE TODOS OS TIPOS DE USUARIO
        if (
            empty($vo->getNome()) || empty($vo->getTipo()) || empty($vo->getEmail()) ||
            empty($vo->getCPF()) || empty($vo->getTelefone()) || empty($vo->getRua()) ||
            empty($vo->getBairro()) || empty($vo->getCEP()) || empty($vo->getCidade()) ||
            empty($vo->getEstado())

        ) {
            return 0;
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
    {// Colocamos array|int|bool para impedir erro em id vazio no postman (aparece "result": false)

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
        Util::ChamarPagina('http://localhost/ControleOs/src/View/adm/novo_usuario');

        // return 1;    
    }
}
