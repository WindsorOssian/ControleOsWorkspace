<?php

namespace Src\Model;

use Exception;
use Src\Model\Conexao;
use Src\VO\EquipamentoVO;
use Src\Model\SQL\EQUIPAMENTO_SQL;
use Src\VO\AlocarVO;

class EquipamentoMODEL extends Conexao
{

    private $conexao;

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }

    public function CadastrarEquipamentoMODEL(EquipamentoVO $vo): int
    {
        $sql = $this->conexao->prepare(EQUIPAMENTO_SQL::INSERIR_EQUIPAMENTO());

        $i = 1;

        $sql->bindValue($i++, $vo->getIdentificacao());
        $sql->bindValue($i++, $vo->getDescricao());
        $sql->bindValue($i++, $vo->getSituacao());
        $sql->bindValue($i++, $vo->getTipo());
        $sql->bindValue($i++, $vo->getModelo());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            return -1;
        }
    }


    public function AlterarEquipamentoMODEL(EquipamentoVO $vo): int
    {
        $sql = $this->conexao->prepare(EQUIPAMENTO_SQL::ALTERAR_EQUIPAMENTO());
        // Segue a ordem do sql
        $i = 1;

        $sql->bindValue($i++, $vo->getIdentificacao());
        $sql->bindValue($i++, $vo->getDescricao());
        $sql->bindValue($i++, $vo->getTipo());
        $sql->bindValue($i++, $vo->getModelo());
        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            return -1;
        }
    }


    public function FiltrarEquipamentoMODEL($tipoId, $modeloId, $situacao) // No parâmetro vai o objeto inteiro
    {
        $sql = $this->conexao->prepare(EQUIPAMENTO_SQL::FILTRAR_EQUIPAMENTO($tipoId, $modeloId));

        $i = 1;

        $sql->bindValue($i++, $situacao);

        if ($tipoId != '' && $modeloId != '') {

            $sql->bindValue($i++, $modeloId);
            $sql->bindValue($i++, $tipoId);
        } else if ($tipoId == '' && $modeloId != '') {

            $sql->bindValue($i++, $modeloId);
        } else if ($tipoId != '' && $modeloId == '') {

            $sql->bindValue($i++, $tipoId);
        }

        $sql->execute();

        return $sql->fetchAll(\PDO::FETCH_ASSOC);
    }


    public function DetalharEquipamentoMODEL(int $id): array | string
    {
        $sql = $this->conexao->prepare(EQUIPAMENTO_SQL::DETALHAR_EQUIPAMENTO());

        $sql->bindValue(1, $id);

        $sql->execute();

        return $sql->fetch(\PDO::FETCH_ASSOC);
        // Só o fetch é indicado para trazer uma única linha, no caso foi um único id
    }

    
    public function ListarEquipamentosAlocadosSetorMODEL(int $idSetor, int $situacaoAlocado): array | null
    {
        $sql = $this->conexao->prepare(EQUIPAMENTO_SQL::EQUIPAMENTOS_ALOCADOS_SETOR());

        $sql->bindValue(1, $idSetor);
        $sql->bindValue(2, $situacaoAlocado);

        $sql->execute();

        return $sql->fetchAll(\PDO::FETCH_ASSOC);
        // Só o fetch é indicado para trazer uma única linha, no caso foi um único id
    }


    public function SelecionarEquipamentoNaoAlocadosMODEL(int $sit_equipamento, int $sit_alocar): array | string
    {
        $sql = $this->conexao->prepare(EQUIPAMENTO_SQL::SELECIONAR_EQUIPAMENTOS_NAO_ALOCADOS());

        $i = 1;

        $sql->bindValue($i++, $sit_equipamento);
        $sql->bindValue($i++, $sit_alocar);

        $sql->execute();

        return $sql->fetchAll(\PDO::FETCH_ASSOC);
        // Só o fetch é indicado para trazer uma única linha, no caso foi um único id
    }

    
    public function ExcluirEquipamentoMODEL(EquipamentoVO $vo)
    {
        $sql = $this->conexao->prepare(EQUIPAMENTO_SQL::EXCLUIR_EQUIPAMENTO());

        $sql->bindValue(1, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex){
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            return -1;
        }
    }

    public function RemoverEquipamentoSetorMODEL(AlocarVO $vo): int
    {
        $sql = $this->conexao->prepare(EQUIPAMENTO_SQL::REMOVER_EQUIPAMENTO_SETOR());
        // Segue a ordem do sql
        $i = 1;

        $sql->bindValue($i++, $vo->getDataRemover());
        $sql->bindValue($i++, $vo->getSituacao());
        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            return -1;
        }
    }

    public function DescartarEquipamentoMODEL(EquipamentoVO $vo): int
    {
        $sql = $this->conexao->prepare(EQUIPAMENTO_SQL::DESCARTE_EQUIPAMENTO());
        // Segue a ordem do sql
        $i = 1;

        $sql->bindValue($i++, $vo->getDataDescarte());
        $sql->bindValue($i++, $vo->getMotivoDescarte());
        $sql->bindValue($i++, $vo->getSituacao());
        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::GravarErroLog($vo);
            return -1;
        }
    }

    public function AlocarEquipamentoMODEL(AlocarVO $vo): int
    {
        $sql = $this->conexao->prepare(EQUIPAMENTO_SQL::ALOCAR_EQUIPAMENTO());

        $i = 1;

        $sql->bindValue($i++, $vo->getDataAlocar());
        $sql->bindValue($i++, $vo->getSituacao());
        $sql->bindValue($i++, $vo->getIdSetor());
        $sql->bindValue($i++, $vo->getIdEquipamento());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage()); // Coloque a extends LogErroVO no AlocarVO para evitar possível erro aqui
            parent::GravarErroLog($vo);
            return -1;
        }
    }


}
