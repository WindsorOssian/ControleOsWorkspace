<?php

namespace Src\Controller;

use Src\VO\SetorVO;
use Src\Model\SetorMODEL;
use Src\Public\Util;

class SetorCTRL
{ // Tipar os itens que vierem

    private $model; // Restringir essa classe

    public function __construct() // tem a função de inicializar a propriedade  // garantindo que sempre que um objeto de TipoEquipamentoCTRL for criado, ele já tenha um objeto de TipoEquipamentoMODEL pronto para ser usado.
    {
        $this->model = new SetorMODEL();
    }


    // public function CadastrarTipoEquipamentoCTRL(TipoVO $vo): int // $vo vem da dataview
    // {
    //     // foi checado
    //     if (empty($vo->getNomeTipo())) // Se estiver vazio (empty) o $vo, retorna 0
    //         return 0; // Quando for uma única linha executada e a condição do if for verdadeira, não precisa de {} 

    //         $vo->setCodLogado(Util::CodigoLogado());

    //         $vo->setFuncaoErro(CADASTRAR_TIPO_EQUIPAMENTO);

    //     // Chama a função, o metodo que se quer na camada da frente passando o objeto validado
    //     $ret = $this->model->CadastrarTipoEquipamentoMODEL($vo); // Acessar o recurso do objeto criado
    //     // cria uma variavel chamada $ret para receber o retorno (1 ou -1)
    //     return $ret;
    // }


    public function ConsultarSetorCTRL()
    {
        return $this->model->ConsultarSetorMODEL();
    }


    // public function AlterarTipoEquipamentoCTRL(TipoVO $vo): int // $vo vem da dataview
    // {
    //     // foi checado
    //     if (empty($vo->getNomeTipo()) || empty($vo->getId())) 
    //         return 0; 
       
    //     return $this->model->AlterarTipoEquipamentoMODEL($vo);
    // }


    // public function ExcluirTipoEquipamentoCTRL(TipoVO $vo)
    // {
    //     if(empty($vo->getId()))
    //         return 0;

    //         $vo->setCodLogado(Util::CodigoLogado());

    //         $vo->setFuncaoErro(EXCLUIR_TIPO_EQUIPAMENTO);

    //     return $this->model->ExcluirTipoEquipamentoMODEL($vo);
    // }
    

}
