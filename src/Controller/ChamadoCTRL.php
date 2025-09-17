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
}