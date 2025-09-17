<?php
// Os VO estão de acordo com a colunas no BD se vc aumentar ou tirar, irá ter que atualizar seu BD e seu VO respectivo
namespace Src\VO;

use Src\Public\Util;

class AlocarVO extends LogErroVO
{ // Nesse caso não herda o id pq seria o id do equipamento e iria sobrecarregar

    private $id; // Só está aqui porque pode alterar depois.
    private $equipamento_id;
    private $setor_id;
    private $situacao;

    // GET e SET é a representação de uma entrada e saída de uma coluna no BD

    //GET e SET Situação
    public function setSituacao(int $p_id) : void
    {
        $this->situacao = $p_id;
    }
    public function getSituacao() : int
    {
        return $this->situacao;
    }

    //GET e SET ID
    public function setId(int $p_id) : void
    {
        $this->id = $p_id;
    }
    public function getId() : int
    {
        return $this->id;
    }
    //GET e SET Equipamento
    public function setIdEquipamento(int $equipamento_id) : void // Com chave estrangeira você só menciona no set/get
    {
        $this->equipamento_id = $equipamento_id;
    }
    public function getIdEquipamento() : int
    {
        return $this->equipamento_id;
    }
    //Get e Set Setor
    public function setIdSetor(int $p_setor) : void // Com chave estrangeira você só menciona no set/get
    { 
        $this->setor_id = $p_setor; 
    }
    public function getIdSetor() : int
    { 
        return $this->setor_id;
         
    }
    // Leitura data Get
    public function getDataAlocar() : string
    {
        return Util::DataAtual();
    }
    // Leitura data Get remover
    public function getDataRemover() : string
    {
        return Util::DataAtual();
    }

}













