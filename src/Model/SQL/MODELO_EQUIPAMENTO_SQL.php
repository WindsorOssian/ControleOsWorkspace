<?php

namespace Src\Model\SQL;


class MODELO_EQUIPAMENTO_SQL
{   // Static não instância
    public static function INSERIR_MODELO_EQUIPAMENTO() : string
    {
        $sql = 'INSERT INTO tb_modelo (nome_modelo) values (?)';

        return $sql;
    }

    public static function SELECIONAR_MODELO_EQUIPAMENTO() : string
    {
        $sql = 'SELECT      id, 
                            nome_modelo
                FROM        tb_modelo
                ORDER BY    nome_modelo';

        return $sql;
    }

    public static function ALTERAR_MODELO_EQUIPAMENTO() : string
    {
        $sql = 'UPDATE      tb_modelo
                SET         nome_modelo = ?
                WHERE       id = ?';
        
        return $sql;
    }

    public static function EXCLUIR_MODELO_EQUIPAMENTO() : string
    {
        $sql = 'DELETE FROM     tb_modelo
                WHERE           id = ?';

        return $sql;

        
    }


}
