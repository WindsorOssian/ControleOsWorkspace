<?php

namespace Src\Model;

use Exception;
use Src\Controller\SetorCTRL;
use Src\Model\Conexao;
use Src\VO\SetorVO;
use Src\Model\SQL\SETOR_SQL;

class SetorMODEL extends Conexao // Serve para possuir as funções da Conexão como o CRUD
{

    private $conexao;

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }


    public function CadastrarSetorMODEL(SetorVO $vo)
    {
        $sql = $this->conexao->prepare(SETOR_SQL::INSERIR_SETOR());

        $sql->bindValue(1, $vo->getNomeSetor());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage()); // Setando o erro na $vo
            parent::GravarErroLog($vo);
            return -1;
        }

    }


    public function ConsultarSetorMODEL()
    {
        $sql = $this->conexao->prepare(SETOR_SQL::SELECIONAR_SETOR());
        $sql->execute();
        return $sql->fetchAll(\PDO::FETCH_ASSOC); // Pesquisa do Banco
    }


    public function AlterarSetorMODEL(SetorVO $vo): int
    {

        $sql = $this->conexao->prepare(SETOR_SQL::ALTERAR_SETOR());
        $i = 1;

        $sql->bindValue($i++, $vo->getNomeSetor());
        $sql->bindValue($i++, $vo->getId());
        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            //echo $ex->getMessage();
            
            return -1;
        }
    }


    public function ExcluirSetorMODEL(SetorVO $vo)
    {

        $sql = $this->conexao->prepare(SETOR_SQL::EXLUIR_SETOR());
        $sql->bindValue(1, $vo->getId());
        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            return -1;
        }
    }


}
