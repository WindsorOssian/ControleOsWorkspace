<?php

namespace Src\Controller;

use Src\VO\ModeloVO;
use Src\Model\ModeloEquipamentoMODEL;
use Src\Public\Util;

class ModeloEquipamentoCTRL
{
    
    private $model; // Variavel de propriedade sejá preenchida pelo consultor

    public function __construct() // tem a função de inicializar a propriedade // Ele é executado quando instancia a classe
    {
        $this->model = new ModeloEquipamentoMODEL();
    }

    public function CadastrarModeloCTRL(ModeloVO $vo): int // Objeto do tipo ModeloVO por parâmetro da tela(view)
    {// A classe ModeloVO virou um tipo
        if(empty($vo->getNomeModelo())) // Se estiver vazio (empty) o $vo, retorna 0
            return 0; 

        $vo->setFuncaoErro(CADASTRAR_MODELO_EQUIPAMENTO);

        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->CadastrarModeloEquipamentoMODEL($vo);
        

    }


    public function ConsultarModeloCTRL() : array
    {

        return $this->model->ConsultarModeloEquipamentoMODEL();

    }



    public function AlterarModeloCTRL(ModeloVO $vo): int // Objeto do tipo ModeloVO por parâmetro da tela(view)
    {// A classe ModeloVO virou um tipo
        if(empty($vo->getNomeModelo()) || empty($vo->getId())) // Se estiver vazio (empty) o $vo, retorna 0
            return 0; 

        $vo->setFuncaoErro(ALTERAR_MODELO_EQUIPAMENTO);

        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->AlterarModeloEquipamentoMODEL($vo);
        

    }



    public function ExcluirModeloCTRL(ModeloVO $vo): int
    {// A classe ModeloVO virou um tipo
        if(empty($vo->getId()))
            return 0; 

        $vo->setFuncaoErro(EXCLUIR_MODELO_EQUIPAMENTO);

        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->ExcluirModeloEquipamentoMODEL($vo);
        

    }


}
