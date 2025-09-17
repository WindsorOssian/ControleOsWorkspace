<?php

namespace Src\Controller;

use Src\Model\EquipamentoMODEL;
use Src\Public\Util;
use Src\VO\EquipamentoVO;
use Src\VO\AlocarVO;

class EquipamentoCTRL
{
    private $model;

    public function __construct()
    {
        $this->model = new EquipamentoMODEL;
    }

    public function CadastrarEquipamentoCTRL(EquipamentoVO $vo): int // Objeto do tipo ModeloVO por parâmetro da tela(view)
    { // A classe ModeloVO virou um tipo
        if (
            empty($vo->getTipo()) || empty($vo->getModelo()) ||
            empty($vo->getIdentificacao()) || empty($vo->getDescricao())
        ) // Se estiver vazio (empty) o $vo, retorna 0   //get vai recuperar o valor inserido
            return 0;

        $vo->setSituacao(SITUACAO_ATIVO);
        $vo->setFuncaoErro(CADASTRAR_EQUIPAMENTO);
        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->CadastrarEquipamentoMODEL($vo);
    }


    public function AlterarEquipamentoCTRL(EquipamentoVO $vo): int // Objeto do tipo ModeloVO por parâmetro da tela(view)
    { // A classe ModeloVO virou um tipo
        if (
            empty($vo->getTipo()) || empty($vo->getModelo()) ||
            empty($vo->getIdentificacao()) || empty($vo->getDescricao()) ||
            empty($vo->getId())
        ) // Se estiver vazio (empty) o $vo, retorna 0   //get vai recuperar o valor inserido
            return 0;

        $vo->setFuncaoErro(ALTERAR_EQUIPAMENTO);
        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->AlterarEquipamentoMODEL($vo);
    }


    public function FiltrarEquipamentoCTRL($tipoId, $modeloId): array
    {
        return $this->model->FiltrarEquipamentoMODEL($tipoId, $modeloId, SITUACAO_EQUIPAMENTO_REMOVIDO);
    }


    public function DetalharEquipamentoCTRL(int $id): array | string
    {
        return $this->model->DetalharEquipamentoMODEL($id);
    }


    public function ExcluirEquipamentoCTRL(EquipamentoVO $vo)
    {
        if (empty($vo->getId()))
            return 0;

        $vo->setCodLogado(Util::CodigoLogado());

        $vo->setFuncaoErro(EXCLUIR_EQUIPAMENTO);

        return $this->model->ExcluirEquipamentoMODEL($vo);
    }

    public function DescartarEquipamentoCTRL(EquipamentoVO $vo): int
    {
        if (
            empty($vo->getMotivoDescarte()) || empty($vo->getDataDescarte()) ||
            empty($vo->getId())
        ) // Se estiver vazio (empty) o $vo, retorna 0   //get vai recuperar o valor inserido
            return 0;

        $vo->setSituacao(SITUACAO_DESCARTADO);
        $vo->setFuncaoErro(DESCARTE_EQUIPAMENTO);
        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->DescartarEquipamentoMODEL($vo);
    }

    public function SelecionarEquipamentoNaoAlocadosCTRL(): array | null
    {

        return $this->model->SelecionarEquipamentoNaoAlocadosMODEL(SITUACAO_ATIVO, SITUACAO_EQUIPAMENTO_REMOVIDO);
    }

    public function AlocarEquipamentoCTRL(AlocarVO $vo): int
    {

        if (empty($vo->getIdEquipamento()) || empty($vo->getIdSetor()))

            return 0;

        $vo->setSituacao(SITUACAO_EQUIPAMENTO_ALOCADO); // Camada de regra de negócio, ele é obrigatório mesmo que não tenha campo para digitar na tela   
        $vo->setFuncaoErro(ALOCAR_EQUIPAMENTO);
        $vo->setCodLogado(Util::CodigoLogado());
        

        return $this->model->AlocarEquipamentoMODEL($vo);
    }

    public function ListarEquipamentosAlocadosSetorCTRL(int $idSetor): array | null
    {   // Não colocamos o int $situacaoAlocado no parametro por que iremos pegar ele na regra de negocio SITUACAO_EQUIPAMENTO_ALOCADO

        return$this->model->ListarEquipamentosAlocadosSetorMODEL($idSetor, SITUACAO_EQUIPAMENTO_ALOCADO);

    }

    public function RemoverEquipamentoSetorCTRL(AlocarVO $vo): int
    {

        $vo->setFuncaoErro(REMOVER_ALOCAR_EQUIPAMENTO);
        $vo->setCodLogado(Util::CodigoLogado());
        $vo->setSituacao(SITUACAO_EQUIPAMENTO_REMOVIDO);

        return $this->model->RemoverEquipamentoSetorMODEL($vo);

    }

}
