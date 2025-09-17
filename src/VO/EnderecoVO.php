<?php

namespace Src\VO;

use Src\Public\Util;
use Src\VO\LogErroVO;

class EnderecoVO extends LogErroVO
{

    private $id;
    private $rua;
    private $bairro;
    private $cep;
    // private $usuario_id;
    private $cidade;
    private $estado;

    public function setEnderecoId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getEnderecoId(): int
    {
        return $this->id;
    }


    public function setRua(string $rua)
    {
        $this->rua = Util::RemoverTags($rua);
    }
    public function getRua(): string
    {
        return $this->rua;
    }


    public function setBairro(string $bairro)
    {
        $this->bairro = Util::RemoverTags($bairro);
    }
    public function getBairro(): string
    {
        return $this->bairro;
    }


    public function setCEP($cep): void
    {
        $this->cep = Util::TirarCaracteresEspeciais($cep);
    }
    public function getCEP(): string
    {
        return $this->cep;
    }

    // Não vai precisar agora
    // public function setUsuarioId(int $usuario_id): void
    // {
    //     $this->usuario_id = $usuario_id;
    // }
    // public function getUsuarioId(): int
    // {
    //     return $this->usuario_id;
    // }


    public function setCidade(string $cidade): void
    {
        $this->cidade = $cidade;
    }
    public function getCidade(): string
    {
        return $this->cidade;
    }

    public function setEstado(string $estado): void
    {
        $this->estado = $estado;
    }
    public function getEstado(): string
    {
        return $this->estado;
    }











}