<?php

namespace Src\VO; // Serve para ser usado em outros lugares
use Src\VO\LogErroVO;

use Src\Public\Util;

class SetorVO extends LogErroVO{

    private $id;
    private $nome;

    // Get e Set id
    public function setId(int $p_id) : void
    {
        $this->id = $p_id; // acessar o recurso da propriedade id que está recebendo o parametro $p_id
    }
    public function getId() : int
    {
        return $this->id;
    }

    // Get e Set NomeModelo
    public function setNomeSetor(string $p_nome) : void
    {
        $this->nome = Util::RemoverTags($p_nome);
    }
    public function getNomeSetor() : string
    {
        return $this->nome;
    }

}