<?php

namespace Src\Model;

use Exception;
use Src\Model\Conexao;
use Src\VO\ModeloVO;
use Src\Model\SQL\MODELO_EQUIPAMENTO_SQL;

class ModeloEquipamentoMODEL extends Conexao // Serve para possuir as funções da Conexão como o CRUD
{

    private $conexao;

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }


    public function CadastrarModeloEquipamentoMODEL(ModeloVO $vo)
    {

        $sql = $this->conexao->prepare(MODELO_EQUIPAMENTO_SQL::INSERIR_MODELO_EQUIPAMENTO());

        $sql->bindValue(1, $vo->getNomeModelo());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage()); // Setando o erro na $vo
            parent::GravarErroLog($vo);
            return -1;
        }
    }


    public function ConsultarModeloEquipamentoMODEL()
    {
        $sql = $this->conexao->prepare(MODELO_EQUIPAMENTO_SQL::SELECIONAR_MODELO_EQUIPAMENTO());
        $sql->execute();
        return $sql->fetchAll(\PDO::FETCH_ASSOC); // Pesquisa do Banco
    }


    public function AlterarModeloEquipamentoMODEL(ModeloVO $vo)
    {

        $sql = $this->conexao->prepare(MODELO_EQUIPAMENTO_SQL::ALTERAR_MODELO_EQUIPAMENTO());

        // Vamo supor que errou a ordem dos bindValue em relação aos ?
        // Realiza tipo um loop

        $i = 1;

        $sql->bindValue($i++, $vo->getNomeModelo());
        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
           // echo $ex->getMessage();
            return -1;
        }
    }


    public function ExcluirModeloEquipamentoMODEL(ModeloVO $vo) // No parâmetro vai o objeto inteiro
    {
        $sql = $this->conexao->prepare(MODELO_EQUIPAMENTO_SQL::EXCLUIR_MODELO_EQUIPAMENTO());

        $sql->bindValue(1, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex){
          // echo $ex->getMessage();
            return -1;
        }
    }



}
