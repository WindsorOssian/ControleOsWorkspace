<?php

namespace Src\Model;

use Exception;
use Src\Model\Conexao;
use Src\VO\TipoVO;
use Src\Model\SQL\TIPO_EQUIPAMENTO_SQL;

class TipoEquipamentoMODEL extends Conexao // Serve para possuir as funções da Conexão como o CRUD
{

    private $conexao;

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }


    public function CadastrarTipoEquipamentoMODEL(TipoVO $vo)
    {

        $sql = $this->conexao->prepare('call proc_tipo_cadastrar(?);');

        $sql->bindValue(1, $vo->getNomeTipo());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage()); // Setando o erro na $vo
            parent::GravarErroLog($vo);
            return -1;
        }
    }


    public function ConsultarTipoEquipamentoMODEL()
    {
        $sql = $this->conexao->prepare('call proc_tipo_consultar()');
        $sql->execute();
        return $sql->fetchAll(\PDO::FETCH_ASSOC); // Pesquisa do Banco
    }


    public function AlterarTipoEquipamentoMODEL(TipoVO $vo)
    {

        $sql = $this->conexao->prepare('call proc_tipo_alterar(?,?);');

        // Vamo supor que errou a ordem dos bindValue em relação aos ?
        // Realiza tipo um loop

        $i = 1;

        $sql->bindValue($i++, $vo->getNomeTipo());
        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex){
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            return -1;
        }
    }


    public function ExcluirTipoEquipamentoMODEL(TipoVO $vo) // No parâmetro vai o objeto inteiro
    {
        $sql = $this->conexao->prepare('call proc_tipo_excluir(?);');

        $sql->bindValue(1, $vo->getId());

        // try {
        //     $sql->execute();
        //     return 1;
        // } catch (Exception $ex){
        //     echo $ex->getMessage();
        //     return -1;
        // }

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex){
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            return -1;
        }
    }


}
