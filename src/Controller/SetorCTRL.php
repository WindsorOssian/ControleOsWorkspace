<?php

namespace Src\Controller;

use Src\VO\SetorVO;
use Src\Model\SetorMODEL;
use Src\Public\Util;
use Src\VO\TipoVO;

class SetorCTRL
{ // Tipar os itens que vierem

    private $model; // Restringir essa classe

    public function __construct() // tem a função de inicializar a propriedade  // garantindo que sempre que um objeto de TipoEquipamentoCTRL for criado, ele já tenha um objeto de TipoEquipamentoMODEL pronto para ser usado.
    {
        $this->model = new SetorMODEL();
    }

    public function CadastrarSetorCTRL(SetorVO $vo)
    {
        if(empty($vo->getNomeSetor()))
            return 0;

        $vo->setFuncaoErro(CADASTRAR_SETOR);
        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->CadastrarSetorModel($vo);
    }


    public function ConsultarSetorCTRL(): array
    {
        return $this->model->ConsultarSetorMODEL();
    }


    public function AlterarSetorCTRL(SetorVO $vo): int
    {
        if (empty($vo->getNomeSetor()) || empty($vo->getId()))
            return 0;

        $vo->setCodLogado(Util::CodigoLogado());
        $vo->setFuncaoErro(ALTERAR_SETOR);

        return $this->model->AlterarSetorMODEL($vo);
    }

    public function ExcluirSetorCTRL(SetorVO $vo){
        if(empty($vo->getId()))
        return 0;
        
        $vo->setFuncaoErro(EXCLUIR_SETOR);
        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->ExcluirSetorMODEL($vo);

    }

}
