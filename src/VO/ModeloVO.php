<?php

namespace Src\VO; // Serve para ser usado em outros lugares

use Src\Public\Util;

class ModeloVO extends LogErroVO{ // Precisa adicionar a extends para que na ModeloEquipamentoModel.php, o setErroTecnico funcione

    private $id;
    private $nome_modelo;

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
    public function setNomeModelo(string $p_nome_modelo) : void
    {
        $this->nome_modelo = Util::RemoverTags($p_nome_modelo);
    }
    public function getNomeModelo() : string
    {
        return $this->nome_modelo;
    }

}