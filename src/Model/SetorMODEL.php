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


    // public function CadastrarTipoEquipamentoMODEL(TipoVO $vo)
    // {

    //     $sql = $this->conexao->prepare(TIPO_EQUIPAMENTO_SQL::INSERIR_TIPO_EQUIPAMENTO());

    //     $sql->bindValue(1, $vo->getNomeTipo());

    //     try {
    //         $sql->execute();
    //         return 1;
    //     } catch (Exception $ex) {
    //         $vo->setErroTecnico($ex->getMessage()); // Setando o erro na $vo
    //         parent::GravarErroLog($vo);
    //         return -1;
    //     }
    // }


    public function ConsultarSetorMODEL()
    {
        $sql = $this->conexao->prepare(SETOR_SQL::SELECIONAR_SETOR());
        $sql->execute();
        return $sql->fetchAll(\PDO::FETCH_ASSOC); // Pesquisa do Banco
    }


    // public function AlterarTipoEquipamentoMODEL(TipoVO $vo)
    // {

    //     $sql = $this->conexao->prepare(TIPO_EQUIPAMENTO_SQL::ALTERAR_TIPO_EQUIPAMENTO());

    //     // Vamo supor que errou a ordem dos bindValue em relação aos ?
    //     // Realiza tipo um loop

    //     $i = 1;

    //     $sql->bindValue($i++, $vo->getNomeTipo());
    //     $sql->bindValue($i++, $vo->getId());

    //     try {
    //         $sql->execute();
    //         return 1;
    //     } catch (Exception $ex) {
    //         echo $ex->getMessage();
    //         return -1;
    //     }
    // }


    // public function ExcluirTipoEquipamentoMODEL(TipoVO $vo) // No parâmetro vai o objeto inteiro
    // {
    //     $sql = $this->conexao->prepare(TIPO_EQUIPAMENTO_SQL::EXCLUIR_TIPO_EQUIPAMENTO());

    //     $sql->bindValue(1, $vo->getId());

    //     try {
    //         $sql->execute();
    //         return 1;
    //     } catch (Exception $ex){
    //         echo $ex->getMessage();
    //         return -1;
    //     }
    // }



}
