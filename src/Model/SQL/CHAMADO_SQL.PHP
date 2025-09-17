<?php

namespace Src\Model\SQL;

class CHAMADO_SQL
{
    public static function ABRIR_CHAMADO(): string
    {

        $sql = 'INSERT INTO tb_chamado
                            (data_abertura, hora_abertura, problema, funcionario_id, alocar_id)
                     VALUES (?,?,?,?,?)';

        return $sql;

    }

    public static function ATUALIZAR_ALOCAMENTO(): string
    {
        $sql = 'UPDATE tb_alocar
                   SET situacao = ?
                 WHERE id = ?';

        return $sql;
    }

    public static function BUSCAR_CHAMADO(): string
    {
        $sql = 'SELECT data_abertura,
		problema,
        data_atendimento,
        tecnico_atendimento_id,
        data_encerramento,
        tecnico_finalizar_id,
        laudo
   FROM tb_chamado
  WHERE id = ?';
        return $sql;
    }

}