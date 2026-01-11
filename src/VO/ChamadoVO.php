<?php

namespace Src\VO;

use Src\Public\Util;

class ChamadoVO extends LogErroVO
{ // Quando usamos o extends LogErroVO no ChamadoMODEL irá permitir usar o setErroTecnico
    
    private $id; // Só está aqui porque pode alterar depois.
    private $problema; // veio depois
    private $laudo; // veio depois
    private $equipamento_id;
    private $tecnico_atendimento_id; // veio depois
    private $tecnico_encerramento_id; // veio depois
    private $funcionario_id; // veio depois
    private $alocar_id; // veio depois
    private $situacao;  // Uma propriedade que não tem na tabela, vai ser necessario para atualizar o banco de dados

    //---- Get Set id chamado
    public function setIdChamado(int $id): void
    {
        $this->id = $id;
    }
    public function getIdChamado(): int
    {
        return $this->id;
    }

    //---- Get Hora e Data Abertura
    public function getDataAbertura(): string
    {
        return Util::DataAtual();
    }
    //---- Leitura data Get 
    public function getHoraAbertura(): string
    {
        return Util::HoraAtual();
    }

    //---- Get Set problema
    public function setProblema(string $problema): void
    {
        $this->problema = $problema;
    }
    public function getProblema(): string
    {
        return $this->problema;
    }

    //---- Leitura data atendimento Get
    public function getDataAtendimento() : string
    {
        return Util::DataAtual();
    }
    //---- Leitura hora atendimento Get 
    public function getHoraAtendimento() : string
    {
        return Util::HoraAtual();
    }

    //---- Get e Set Laudo
    public function setLaudo(string $laudo): void
    { 
        $this->laudo = Util::RemoverTags($laudo);
    }
    public function getLaudo(): string
    { 
        return $this->laudo;  
    }

    //---- Get data hora do Encerramento
    public function getDataEncerramento(): string
    {
        return Util::DataAtual();
    }

    public function getHoraEncerramento(): string
    {
        return Util::HoraAtual();
    }

    //---- GET e SET Equipamento
    public function setIdEquipamento(int $equipamento_id) : void // Com chave estrangeira você só menciona no set/get
    {
        $this->equipamento_id = Util::RemoverTags($equipamento_id);
    }
    public function getIdEquipamento() : int
    {
        return $this->equipamento_id;
    }

    //---- Get sett tec atendimento
    public function setIdTecnicoAtendimento(int $tecnico_atendimento_id): void
    {
        $this->tecnico_atendimento_id = Util::RemoverTags($tecnico_atendimento_id);
    }
    public function getIdTecnicoAtendimento(): int
    {
        return $this->tecnico_atendimento_id;
    }

    //---- Get sett tec encerramento
    public function setIdTecnicoEncerramento(int $tecnico_encerramento_id): void
    {
        $this->tecnico_encerramento_id = Util::RemoverTags($tecnico_encerramento_id);
    }
    public function getIdTecnicoEncerramento(): int
    {
        return $this->tecnico_encerramento_id;
    }

    //---- GET ID FUNCIONÁRIO
    public function setIdFuncionario(int $funcionario_id): void
    {
        $this->funcionario_id = Util::RemoverTags($funcionario_id);
    }
    public function getIdFuncionario(): int
    {
        return $this->funcionario_id;
    }
    public function setIdAlocar(int $alocar_id): void
    {
        $this->alocar_id = $alocar_id;
    }
    public function getIdAlocar(): int
    {
        return $this->alocar_id;
    }

    //---- Get Set id chamado
    public function setSituacao(int $situacao): void
    {
        $this->situacao = $situacao;
    }
    public function getSituacao(): int
    {
        return $this->situacao;
    }
    

}



