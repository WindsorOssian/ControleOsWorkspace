<?php

namespace Src\Controller;

use Src\Model\ChamadoMODEL;
use Src\Public\Util;
use Src\VO\ChamadoVO;

class ChamadoCTRL
{
    private $model;

    public function __construct() // Fazemos um $model, tipo o oposto do ChamadoMODEL.php
    {
        $this->model = new ChamadoMODEL();
    }

    public function AbrirChamadoCTRL(ChamadoVO $vo, $tem_sessao = true): int // Objeto do tipo ModeloVO por parâmetro da tela(view)
    { // A classe ModeloVO virou um tipo
        if (

            empty($vo->getProblema()) || empty($vo->getIdAlocar())

        ) // Se estiver vazio (empty) o $vo, retorna 0   //get vai recuperar o valor inserido
            return 0;

        $vo->setFuncaoErro(ABRIR_CHAMADO);
        $vo->setCodLogado($tem_sessao ? Util::CodigoLogado() : $vo->getIdFuncionario());
        $vo->setSituacao(SITUACAO_EQUIPAMENTO_MANUTENCAO); // Para atualizar o banco de dados

        return $this->model->AbrirChamadoMODEL($vo);
    }

    public function FiltrarChamadoCTRL(int $situacao, int $setor_id = -1): array | null
    { // Colocamos $setor_id = 0 para que não seja obrigatório
        return $this->model->FiltrarChamadoMODEL($situacao, $setor_id);
    } // A dataview iria mexer na página do projeto, pois é coletora de informações, nesse caso vamos para a api

    public function DetalharChamadoCTRL(int $id): array | bool
    {// Quando é FETCH o model, aqui colocamos booleano
        return $this->model->DetalharChamadoMODEL($id);
    }

    public function AtenderChamadoCTRL(ChamadoVO $vo): int
    {
        if(empty($vo->getIdTecnicoAtendimento()) || empty($vo->getIdChamado()))
            return 0;

        $vo->setFuncaoErro(ATENDER_CHAMADO);
        $vo->setCodLogado($vo->getIdTecnicoAtendimento());
        
        return $this->model->AtenderChamadoMODEL($vo);
    }

    public function FinalizarChamadoCTRL(ChamadoVO $vo): int
    {
        if(empty($vo->getIdTecnicoEncerramento()) || empty($vo->getIdChamado()) || empty($vo->getLaudo()) || empty($vo->getIdAlocar()))
            return 0;

        $vo->setSituacao(SITUACAO_CHAMADO_FINALIZADO);
        $vo->setFuncaoErro(FINALIZAR_CHAMADO);
        $vo->setCodLogado($vo->getIdTecnicoEncerramento());
        
        return $this->model->FinalizarChamadoMODEL($vo);
    }

    public function MostrarDadosChamadoCTRL(): array | bool
    {
        return $this->model->MostrarDadosChamadoMODEL();
    }
}