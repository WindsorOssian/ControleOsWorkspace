<?php

namespace Src\Model;

use Exception;
use Src\Model\Conexao;
use Src\VO\UsuarioVO;
use Src\Model\SQL\USUARIO_SQL;
use Src\VO\FuncionarioVO;
use Src\VO\TecnicoVO;

class UsuarioMODEL extends Conexao // Serve para possuir as funções da Conexão como o CRUD
{

    private $conexao;

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }

    public function AlterarSenhaMODEL(UsuarioVO $vo): int
    {

        $sql = $this->conexao->prepare(USUARIO_SQL::ALTERAR_SENHA());

        $i = 1;

        $sql->bindValue($i++, $vo->getSenha());
        $sql->bindValue($i++, $vo->getId());

        try {
            // Tenta executar a instrução SQL no banco de dados
            $sql->execute();
            // Se deu tudo certo, retorna 1 indicando sucesso
            return 1;
        } catch (Exception $ex) {
            // Se der erro, armazena a mensagem de erro técnico no VO (precisa que o VO herde de Conexao para usar setErroTecnico)
            $vo->setErroTecnico($ex->getMessage()); // O setErroTecnico está no LogErroVO.php
            // Chama o método da classe pai (A classe Conexao) para gravar o erro no log
            parent::GravarErroLog($vo); // O GravarErroLog é um método da Conexao.php ele possui todos os get de erro do LogErroVO.php
            // Retorna -1 indicando que ocorreu um erro
            return -1;
        }
    }

    public function BuscarSenhaMODEL(int $id): array | null
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::BUSCAR_SENHA());

        $sql->bindValue(1, $id);
        $sql->execute();

        return $sql->fetch(\PDO::FETCH_ASSOC);
    }

    // Essa parte de cima podemos chamar de assinatura do método
    public function VerificarCPFDuplicadoMODEL(string $cpf): bool
    { // Podemos chamar essa função na controller para verificar se o cpf já existe no banco de dados

        $sql = $this->conexao->prepare(USUARIO_SQL::BUSCAR_CPF());
        $sql->bindValue(1, $cpf);
        $sql->execute();
        $ver_cpf = $sql->fetch(\PDO::FETCH_ASSOC);

        return $ver_cpf['contar_cpf'] == 0 ? false : true; // Primeiro retorna a linha 0, pois é a primeira linha e a coluna 'contar_cpf'
        // Retiramos o index [0] porque agora estamos pegando direto a coluna contar_cpf, no caso vamos trabalhor com somente um
        // FALSE não existe. Pode continuar (válido).
        // TRUE existe CPF duplicado. NÃO deve continuar (inválido).
    }

    public function ValidarLoginMODEL(string $login, int $status): null | array | bool
    {

        $sql = $this->conexao->prepare(USUARIO_SQL::VALIDAR_LOGIN());
        $sql->bindValue(1, $login);
        $sql->bindValue(2, $status);
        $sql->execute();
        return $sql->fetch(\PDO::FETCH_ASSOC);
    }

    // Define um método público chamado FiltrarUsuarioMODEL
    // Ele recebe um parâmetro do tipo string ($nome) que será usado na filtragem
    // E retorna um array com os resultados encontrados no banco de dados
    public function FiltrarUsuarioMODEL(string $nome): array
    {
        // Prepara uma consulta SQL usando a função FILTRAR_USUARIO da classe USUARIO_SQL
        // Isso cria um statement (declaração preparada) para ser executado com segurança
        $sql = $this->conexao->prepare(USUARIO_SQL::FILTRAR_USUARIO());

        // Substitui o primeiro parâmetro (?) da query por "%$nome%"
        // O uso de % antes e depois permite que a busca encontre qualquer ocorrência parcial do nome
        // Exemplo: se $nome = "joão", a consulta buscará "%joão%" (pode encontrar "joaomario", "joãozinho", etc.)
        $sql->bindValue(1, "%$nome%"); // O padrão para especificar o LIKE é "%itemqueseprocura%"

        // Executa a consulta no banco de dados
        $sql->execute();

        // Retorna todos os resultados encontrados como um array associativo
        // Cada elemento do array será um usuário com chaves como 'id', 'nome_usuario' e 'tipo_usuario'
        return $sql->fetchAll(\PDO::FETCH_ASSOC);
        // Array = coleção/agrupamento de dados.
        // Array associativo = cada item tem uma chave com nome (ex: 'nome_usuario' => 'João').
    }


    public function VerificarEmailDuplicadoMODEL($email): bool
    {

        $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_EMAIL());
        $sql->bindValue(1, $email);
        $sql->execute();
        $ver_email = $sql->fetchAll(\PDO::FETCH_ASSOC);

        return $ver_email[0]['contar_email'] == 0 ? false : true; // Primeiro retorna a linha 0, pois é a primeira linha e a coluna 'contar_email'
        // FALSE não existe. Pode continuar (válido).
        // TRUE existe e-mail duplicado. NÃO deve continuar (inválido).
    }

    public function CadastrarUsuarioMODEL($vo): int
    { //Função genérica e Faz um parâmetro dinâmico

        $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_USUARIO());

        $i = 1;

        $sql->bindValue($i++, $vo->getNome());
        $sql->bindValue($i++, $vo->getTipo());
        $sql->bindValue($i++, $vo->getEmail());
        $sql->bindValue($i++, $vo->getCpf());
        $sql->bindValue($i++, $vo->getSenha());
        $sql->bindValue($i++, $vo->getStatus());
        $sql->bindValue($i++, $vo->getTelefone());

        try {
            $this->conexao->beginTransaction();
            // Cadastra na tb_usuario
            $sql->execute();

            // Recupera o Id do usuario cadastrado

            $id_user = $this->conexao->lastInsertId(); // Função que retorna um recente cadastrado

            switch ($vo->getTipo()) {
                case USUARIO_TECNICO:

                    $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_USUARIO_TECNICO());

                    $i = 1;

                    $sql->bindValue($i++, $id_user);
                    $sql->bindValue($i++, $vo->getNomeEmpresa());
                    // Cadastra na tb_tecnico pq para cada instrução de sql precisa executar
                    $sql->execute();

                    break;

                case USUARIO_FUNCIONARIO:

                    $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_USUARIO_FUNCIONARIO());

                    $i = 1;

                    $sql->bindValue($i++, $id_user);
                    $sql->bindValue($i++, $vo->getIdSetor());
                    // Cadastra na tb_funcionario
                    $sql->execute();

                    break;
            }

            // PROCESSO QUE GRAVA O ENDEREÇO

            // VERIFICA SE A CIDADE DAQUELE ESTADO EXISTE

            $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_CIDADE_CADASTRADA());
            $sql->bindValue(1, $vo->getCidade());
            $sql->bindValue(2, $vo->getEstado());

            $sql->execute();

            $tem_cidade = $sql->fetchAll(\PDO::FETCH_ASSOC);

            $idcidade = 0;

            // Verifica se encontrou a cidade
            if (count($tem_cidade) > 0) {

                $idcidade = $tem_cidade[0]['id_cidade'];
            } else { // Se precisar cadastrar a cidade executa e irá verificar se existe o estado e se não existir irá cadastrar.

                $id_estado = 0;

                // 2 Passo: Verifica se o estado existe
                $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_ESTADO_CADASTRADO());

                $sql->bindValue(1, $vo->getEstado());

                $sql->execute();

                $tem_estado = $sql->fetchAll(\PDO::FETCH_ASSOC);

                // Verifica se encontou o estado
                if (count($tem_estado) > 0) {

                    $id_estado = $tem_estado[0]['id'];
                } else {

                    // Cadastra o estado

                    $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_ESTADO());

                    $sql->bindValue(1, $vo->getEstado());

                    $sql->execute();

                    $id_estado = $this->conexao->lastInsertId();
                }

                $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_CIDADE());

                $sql->bindValue(1, $vo->getCidade());

                $sql->bindValue(2, $id_estado);

                $sql->execute();

                $idcidade = $this->conexao->lastInsertId(); // Recupera o Id da cidade pq ela não é obrigatória aqui

            }

            $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_ENDERECO());

            $i = 1;

            $sql->bindValue($i++, $vo->getRua());

            $sql->bindValue($i++, $vo->getBairro());

            $sql->bindValue($i++, $vo->getCEP());

            $sql->bindValue($i++, $id_user); // Criou uma variavel para usar o id_user lá em cima $vo->$id_user

            $sql->bindValue($i++, $idcidade);

            $sql->execute();

            // Confirma a transação 
            $this->conexao->commit();

            return 1;
        } catch (Exception $ex) {

            $this->conexao->rollback(); // Em caso de erro, volta todo o processo

            $vo->setErroTecnico($ex->getMessage()); // Setando o erro na $vo

            parent::GravarErroLog($vo);

            return -1;
        }
    }

    // Método público chamado AlterarStatusMODEL, que recebe como parâmetro um objeto da classe UsuarioVO
    // Esse objeto (VO = Value Object) contém os dados do usuário que será atualizado
    // Quando o UsuarioVO está no parâmetro podemos acessar seus métodos como getStatus e getId 
    public function AlterarStatusMODEL(UsuarioVO $vo)
    {

        // Prepara o comando SQL definido na função ALTERAR_STATUS (UPDATE com SET e WHERE)
        // A constante USUARIO_SQL::ALTERAR_STATUS() retorna a string SQL já montada
        $sql = $this->conexao->prepare(USUARIO_SQL::ALTERAR_STATUS());

        // Inicializa um contador $i com valor 1
        // Ele será usado para numerar os parâmetros do bindValue
        $i = 1;

        // Associa o primeiro parâmetro (?) da SQL com o status do usuário (obtido pelo método getStatus() do VO)
        $sql->bindValue($i++, $vo->getStatus());
        // Associa o segundo parâmetro (?) com o ID do usuário (obtido pelo método getId() do VO)
        $sql->bindValue($i++, $vo->getId());

        try {
            // Tenta executar a instrução SQL no banco de dados
            $sql->execute();
            // Se deu tudo certo, retorna 1 indicando sucesso
            return 1;
        } catch (Exception $ex) {
            // Se der erro, armazena a mensagem de erro técnico no VO (precisa que o VO herde de Conexao para usar setErroTecnico)
            $vo->setErroTecnico($ex->getMessage()); // O setErroTecnico está no LogErroVO.php
            // Chama o método da classe pai (A classe Conexao) para gravar o erro no log
            parent::GravarErroLog($vo); // O GravarErroLog é um método da Conexao.php ele possui todos os get de erro do LogErroVO.php
            // Retorna -1 indicando que ocorreu um erro
            return -1;
        }
    }

    // Método responsável por buscar todos os dados detalhados de um usuário específico (por ID),
    // geralmente utilizado para preencher um formulário de edição.
    public function DetalharUsuarioMODEL(int $id): array|bool
    {
        // Prepara a consulta SQL que irá retornar os dados completos do usuário, 
        // incluindo informações pessoais, endereço, cidade, estado, empresa (se técnico) ou setor (se funcionário).
        $sql = $this->conexao->prepare(USUARIO_SQL::DETALHAR_USUARIO());

        // Define o valor do parâmetro (o ID do usuário) para substituir o "?" na consulta
        $sql->bindValue(1, $id);

        // Executa a consulta SQL no banco
        $sql->execute();

        // Retorna o resultado como um array associativo (chaves com os nomes das colunas).
        // Usamos fetch() porque esperamos um único usuário, já que estamos filtrando por ID.
        return $sql->fetch(\PDO::FETCH_ASSOC);
    }


    public function AlterarUsuarioMODEL($vo): int
    { //Função genérica e Faz um parâmetro dinâmico

        $sql = $this->conexao->prepare(USUARIO_SQL::ALTERAR_USUARIO());

        $i = 1;

        $sql->bindValue($i++, $vo->getNome());
        $sql->bindValue($i++, $vo->getEmail());
        $sql->bindValue($i++, $vo->getCpf());
        $sql->bindValue($i++, $vo->getTelefone());
        $sql->bindValue($i++, $vo->getId());

        try {
            $this->conexao->beginTransaction();

            // Alterar na tb_usuario
            $sql->execute();

            switch ($vo->getTipo()) {
                case USUARIO_TECNICO:

                    $sql = $this->conexao->prepare(USUARIO_SQL::ALTERAR_TECNICO());

                    $i = 1;

                    $sql->bindValue($i++, $vo->getNomeEmpresa());
                    $sql->bindValue($i++, $vo->getId());
                    // Altera na tb_tecnico pq para cada instrução de sql precisa executar
                    $sql->execute();

                    break;

                case USUARIO_FUNCIONARIO:

                    $sql = $this->conexao->prepare(USUARIO_SQL::ALTERAR_FUNCIONARIO());

                    $i = 1;

                    $sql->bindValue($i++, $vo->getIdSetor());
                    $sql->bindValue($i++, $vo->getId());
                    // Altera na tb_funcionario
                    $sql->execute();

                    break;
            }

            // PROCESSO QUE GRAVA O ENDEREÇO

            // VERIFICA SE A CIDADE DAQUELE ESTADO EXISTE

            $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_CIDADE_CADASTRADA());
            $sql->bindValue(1, $vo->getCidade());
            $sql->bindValue(2, $vo->getEstado());

            $sql->execute();

            $tem_cidade = $sql->fetchAll(\PDO::FETCH_ASSOC);

            $idcidade = 0;

            // Verifica se encontrou a cidade
            if (count($tem_cidade) > 0) {

                $idcidade = $tem_cidade[0]['id_cidade'];
            } else { // Se precisar cadastrar a cidade executa e irá verificar se existe o estado e se não existir irá cadastrar.

                $id_estado = 0;

                // 2 Passo: Verifica se o estado existe
                $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_ESTADO_CADASTRADO());

                $sql->bindValue(1, $vo->getEstado());

                $sql->execute();

                $tem_estado = $sql->fetchAll(\PDO::FETCH_ASSOC);

                // Verifica se encontou o estado
                if (count($tem_estado) > 0) {

                    $id_estado = $tem_estado[0]['id'];
                } else {

                    // Cadastra o estado

                    $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_ESTADO());

                    $sql->bindValue(1, $vo->getEstado());

                    $sql->execute();

                    $id_estado = $this->conexao->lastInsertId();
                }

                $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_CIDADE());

                $sql->bindValue(1, $vo->getCidade());

                $sql->bindValue(2, $id_estado);

                $sql->execute();

                $idcidade = $this->conexao->lastInsertId(); // Recupera o Id da cidade pq ela não é obrigatória aqui

            }

            $sql = $this->conexao->prepare(USUARIO_SQL::ALTERAR_ENDERECO());

            $i = 1;
            // Segue a ordem do SQL aonde possui o ALTERAR_ENDERECO
            $sql->bindValue($i++, $vo->getRua());

            $sql->bindValue($i++, $vo->getBairro());

            $sql->bindValue($i++, $vo->getCEP());

            $sql->bindValue($i++, $idcidade);

            $sql->bindValue($i++, $vo->getEnderecoId());

            $sql->execute();

            // Confirma a transação 
            $this->conexao->commit();

            return 1;
        } catch (Exception $ex) {

            $this->conexao->rollback(); // Em caso de erro, volta todo o processo

            $vo->setErroTecnico($ex->getMessage()); // Setando o erro na $vo

            parent::GravarErroLog($vo);

            return -1;
        }
    }

    public function RegistrarLogAcesso(int $iduser): void
    {
        $sql = $this->conexao->prepare('call proc_registrar_acesso(?)');
        $sql->bindValue(1, $iduser);
        $sql->execute();
    }

    // Novo método para verificar CPF com exceção do próprio usuário (ao alterar)
    // Dentro da sua classe Usuário_Model

    public function VerificarCPFDuplicadoEdicaoMODEL(string $cpf, int $id_usuario, UsuarioVO $vo): bool // 🚨 RECEBE O VO
    {
        try {
            $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_CPF_CADASTRADO_COM_EXCECAO());
            $sql->bindValue(1, $cpf);
            $sql->bindValue(2, $id_usuario); // Passa o ID para ser EXCLUÍDO da busca

            $sql->execute();

            $contagem = $sql->fetchColumn();

            // Retorna true se encontrou algum registro (CPF duplicado por OUTRO usuário)
            return $contagem > 0;
        } catch (\Exception $ex) {

            // 🚨 AJUSTE AQUI: O VO já veio com a setFuncaoErro definida
            // Agora só completamos com o Erro Técnico e o CodLogado antes de logar.

            // Loga o erro técnico usando o VO que veio da Controller
            $vo->setErroTecnico($ex->getMessage());

            // Chama o método da classe pai (Conexao) para gravar o erro no log
            parent::GravarErroLog($vo);

            // Força um retorno TRUE (erro) para impedir o salvamento em caso de falha no banco
            return true;
        }
    }


    // Novo método para verificar EMAIL com exceção do próprio usuário (ao alterar)
    // Dentro da sua classe Usuario_Model
    public function VerificarEmailDuplicadoEdicaoMODEL(string $email, int $id_usuario, UsuarioVO $vo): bool // 🚨 RECEBE O VO
    {
        try {

            $sql = $this->conexao->prepare(
                USUARIO_SQL::VERIFICAR_EMAIL_CADASTRADO_COM_EXCECAO()
            );

            $sql->bindValue(1, $email);
            $sql->bindValue(2, $id_usuario); // Exclui o próprio usuário

            $sql->execute();

            $contagem = $sql->fetchColumn();

            // Retorna true se encontrou algum registro (EMAIL duplicado por OUTRO usuário)
            return $contagem > 0;
        } catch (\Exception $ex) {

            // 🚨 O VO já veio preparado pela Controller
            // Apenas complementamos com o erro técnico

            $vo->setErroTecnico($ex->getMessage());

            // Grava log usando o método da classe pai
            parent::GravarErroLog($vo);

            // Segurança: se deu erro no banco, BLOQUEIA
            return true;
        }
    }
}
