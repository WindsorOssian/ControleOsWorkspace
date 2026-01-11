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

    public function AtenderChamadoMODEL(ChamadoVO $vo): int
    {
        $sql = $this->conexao->prepare(CHAMADO_SQL::ATENDER_CHAMADO());

        $i = 1;

        $sql->bindValue($i++, $vo->getDataAtendimento());
        $sql->bindValue($i++, $vo->getHoraAtendimento());
        $sql->bindValue($i++, $vo->getIdTecnicoAtendimento());
        $sql->bindValue($i++, $vo->getIdChamado());

        try {
            $sql->execute();

            return 1;

        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            $this->conexao->rollback();
            return -1;
        }
    }

    public function FinalizarChamadoMODEL(ChamadoVO $vo): int
    {
        $sql = $this->conexao->prepare(CHAMADO_SQL::FINALIZAR_CHAMADO());

        $i = 1;

        $sql->bindValue($i++, $vo->getDataEncerramento());
        $sql->bindValue($i++, $vo->getHoraEncerramento());
        $sql->bindValue($i++, $vo->getLaudo());
        $sql->bindValue($i++, $vo->getIdTecnicoEncerramento());
        $sql->bindValue($i++, $vo->getIdChamado());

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

    public function FiltrarChamadoMODEL(int $situacao, int $setor_id): array | null
    {

        // Se não estiver vindo o id do setor, -1
        $tem_setor = $setor_id == -1 ? false : true;

        $sql = $this->conexao->prepare(CHAMADO_SQL::FILTRAR_CHAMADO($situacao, $tem_setor));

        if ($tem_setor)

        $sql->bindValue(1, $setor_id);
        
        $sql->execute();

        return $sql->fetchAll(\PDO::FETCH_ASSOC);
        // Só o fetch é indicado para trazer uma única linha, no caso foi um único id
    }

    public function DetalharChamadoMODEL(int $id): array | bool
    {// Quando é FETCH o model, aqui colocamos booleano

        $sql = $this->conexao->prepare(CHAMADO_SQL::DETALHAR_CHAMADO());

        $sql->bindValue(1, $id);
        
        $sql->execute();

        return $sql->fetch(\PDO::FETCH_ASSOC);
        // Só o fetch é indicado para trazer uma única linha, no caso foi um único id
    }

    public function MostrarDadosChamadoMODEL(): array | bool
    {// Quando é FETCH o model, aqui colocamos booleano

        $sql = $this->conexao->prepare(CHAMADO_SQL::NUMEROS_CHAMADOS_ATUAL());

        $sql->execute();

        return $sql->fetch(\PDO::FETCH_ASSOC);
        // Só o fetch é indicado para trazer uma única linha, no caso foi um único id
    }


}