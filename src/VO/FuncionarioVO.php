<?php

namespace Src\VO;

use Src\VO\UsuarioVO;

class FuncionarioVO extends UsuarioVO{ // Em java herança também é extends

    private $id_setor; // propriedade do banco de dados que no caso seria a herança

    public function setIdSetor(int $p_id) : void // Com chave estrangeira você só menciona no set/get
    { 
        $this->id_setor = $p_id; 
    }
    public function getIdSetor() : int
    { 
        return $this->id_setor; 
    }

}



