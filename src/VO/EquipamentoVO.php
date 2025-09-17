<?php

namespace Src\VO; // Pode ser usado em outras classe porque carimbou o Src\vo

use Src\Public\Util;

class EquipamentoVO extends LogErroVO
{

    private $id;
    private $identificao;
    private $descricao;
    private $situacao;
    private $motivo_desc;
    private $tipo_id;
    private $modelo_id;
    // Devido a alocar possui a mais foi adicionado
    private $alocar_id;
    private $alocar_setor_id;
    private $data_descarte;


    // Get e Set Id
    public function setId(int $p_id): void
    {
        $this->id = $p_id; // acessar o recurso da propriedade id que está recebendo o parametro $p_id
    }
    public function getId(): int
    {
        return $this->id;
    }

    // Get e Set Identifição
    public function setIdentificacao(string $p_identificao): void
    {
        $this->identificao = Util::RemoverTags($p_identificao);
    }
    public function getIdentificacao(): string
    {
        return $this->identificao;
    }

    // Get e Set Descrição
    public function setDescricao(string $p_descricao): void
    {
        $this->descricao = Util::RemoverTags($p_descricao);
    }
    public function getDescricao(): string
    {
        return $this->descricao;
    }

    // Get e Set Situação
    public function setSituacao(int $p_situacao): void
    {
        $this->situacao = $p_situacao;
    }
    public function getSituacao(): int
    {
        return $this->situacao;
    }

    // ### As datas serão pegas no Util, o usuário não irão setar as datas ###
    // Nessa caso o usuário vai setar as datas
    public function setDataDescarte(string $p) : void
    {
        $this->data_descarte = $p;
    }

    public function getDataDescarte(): string
    {
        return $this->data_descarte;
    }

    // Get e Set Motivo Descarte
    public function setMotivoDescarte(string $p_motivo): void
    {
        $this->motivo_desc = $p_motivo;
    }
    public function getMotivoDescarte(): string
    {
        return $this->motivo_desc;
    }

    // Get e Set Tipo
    public function setTipo(int $p_tipo): void
    {
        $this->tipo_id = $p_tipo;
    }
    public function getTipo(): int
    {
        return $this->tipo_id;
    }

    // Get e Set Modelo
    public function setModelo(int $p_modelo): void
    {
        $this->modelo_id = $p_modelo;
    }
    public function getModelo(): int
    {
        return $this->modelo_id;
    }

    // Do alocar Get e Set
    public function setIdAlocar(int $alocar_id): void
    {
        $this->alocar_id = $alocar_id;
    }
    public function getIdAlocar(): int
    {
        return $this->alocar_id;
    }

    // Do alocar Get e Set SetorAlocar
    public function setSetorAlocar(string $alocar_setor_id): void
    {
        $this->alocar_setor_id = Util::RemoverTags($alocar_setor_id);
    }
    public function getSetorAlocar(): string
    {
        return $this->alocar_setor_id;
    }

    // // Leitura data Get Alocar
    // public function getDataAlocar() : string
    // {
    //     return Util::DataAtual();
    // }
    // // Leitura data Get remover
    // public function getDataRemover() : string
    // {
    //     return Util::DataAtual();
    // }


}
