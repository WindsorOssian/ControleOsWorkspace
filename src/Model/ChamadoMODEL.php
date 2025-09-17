<?php

namespace Src\Model;

use Exception;
use Src\Model\Conexao;
use Src\VO\ChamadoVO;
use Src\Model\SQL\CHAMADO_SQL;

class ChamadoMODEL extends Conexao
{

    private $conexao; // Fazemos um conexão de private

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }

    public function AbrirChamadoMODEL(ChamadoVO $vo): int
    {
        $sql = $this->conexao->prepare(CHAMADO_SQL::ABRIR_CHAMADO());

        $i = 1;

        $sql->bindValue($i++, $vo->getDataAbertura());
        $sql->bindValue($i++, $vo->getHoraAbertura());
        $sql->bindValue($i++, $vo->getProblema());
        $sql->bindValue($i++, $vo->getIdFuncionario());
        $sql->bindValue($i++, $vo->getIdAlocar());

        // Porque irá ter duas operações
        $this->conexao->beginTransaction();

        try {
            $sql->execute();

            // Para atualizar o Banco de dados e deixar em manutenção os itens selecionados
            $sql = $this->conexao->prepare(CHAMADO_SQL::ATUALIZAR_ALOCAMENTO());

            $i = 1;

            $sql->bindValue($i++, $vo->getSituacao());
            $sql->bindValue($i++, $vo->getIdAlocar());

            $sql->execute();

            $this->conexao->commit();

            return 1;

        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            $this->conexao->rollback();
            return -1;
        }
    }


}