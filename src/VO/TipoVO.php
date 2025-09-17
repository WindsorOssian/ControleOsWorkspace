<?php

namespace Src\VO;

use Src\Public\Util;
use Src\VO\LogErroVO;

class TipoVO extends LogErroVO{

    private $id;
    private $nome_tipo;


    //GET e SET ID
    public function setId(int $p_id) : void
    {
        $this->id = $p_id;
    }
    public function getId() : int
    {
        return $this->id;
    }

    // GET e Set Nome Tipo
    public function setNomeTipo(string $p_tipo) : void
    {
        $this->nome_tipo = Util::RemoverTags($p_tipo);
    }
    public function getNomeTipo() : string
    { 
        return $this->nome_tipo;
    }

}