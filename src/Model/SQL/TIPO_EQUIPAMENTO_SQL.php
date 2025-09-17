<?php

namespace Src\Model\SQL;


class TIPO_EQUIPAMENTO_SQL
{   // Static não instância
    public static function INSERIR_TIPO_EQUIPAMENTO() // Estamos usando maiusculo para seguir o padrão do php
    {
        $sql = 'INSERT INTO tb_tipo (nome_tipo) values (?)';

        return $sql;
    }

    public static function SELECIONAR_TIPO_EQUIPAMENTO()
    {
        $sql = 'SELECT      id, nome_tipo
                FROM        tb_tipo
                ORDER BY    nome_tipo';

        return $sql;
    }

    public static function ALTERAR_TIPO_EQUIPAMENTO() : string
    {
        $sql = 'UPDATE      tb_tipo
                SET         nome_tipo = ?
                WHERE       id = ?';
        
        return $sql;
    }

    public static function EXCLUIR_TIPO_EQUIPAMENTO() : string
    {
        $sql = 'DELETE FROM     tb_tipo
                WHERE           id = ?';

        return $sql;

        // Ou pode fazer assim:       return 'Delete from tb_tipo where id = ?';
    }












    // // coisa minha
    // public static function EXCLUIR_TIPO_EQUIPAMENTO()
    // {
    //     return 'DELETE FROM tb_tipo 
    //             WHERE       id = ?';
    // }



}
