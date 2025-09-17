<?php

namespace Src\VO;

use Src\Public\Util;
use Src\VO\UsuarioVO;


class TecnicoVO extends UsuarioVO{ // No caso o Id do usuario está sendo herdado pelo UsuarioVO, por isso não está sendo settado aqui ou tipado

    private $nome_empresa;

    public function setNomeEmpresa(string $p_nome) : void
    { // Aqui setta o valor
        $this->nome_empresa = Util::RemoverTags($p_nome); // Essa linha faz com que o valor do parâmetro ($p_id) seja armazenado na propriedade (id)
    }
    public function getNomeEmpresa() : string 
    { 
        return $this->nome_empresa; 
    }

}






