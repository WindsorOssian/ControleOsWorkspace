<?php

namespace Src\Model\SQL;


class SETOR_SQL
{   // Static não instância
    // public static function INSERIR_TIPO_EQUIPAMENTO() // Estamos usando maiusculo para seguir o padrão do php
    // {
    //     $sql = 'INSERT INTO tb_tipo (nome_tipo) values (?)';

    //     return $sql;
    // }

    // Se em algum momento você popular colunas só para testar, atualize no banco de dados e salve, caso contrário irá dar erro e não mostrará as colunas
    public static function SELECIONAR_SETOR(): string
    {
        $sql = 'SELECT      id, nome_setor
                FROM        tb_setor
                ORDER BY    nome_setor';

        return $sql;
    }

    // public static function ALTERAR_TIPO_EQUIPAMENTO() : string
    // {
    //     $sql = 'UPDATE      tb_tipo
    //             SET         nome_tipo = ?
    //             WHERE       id = ?';
        
    //     return $sql;
    // }

    // public static function EXCLUIR_TIPO_EQUIPAMENTO() : string
    // {
    //     $sql = 'DELETE FROM     tb_tipo
    //             WHERE           id = ?';

    //     return $sql;

    //     // Ou pode fazer assim:       return 'Delete from tb_tipo where id = ?';
    // }


}
