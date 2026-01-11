<?php

namespace Src\Model\SQL;


class SETOR_SQL
{   // Static não instância

    // Se em algum momento você popular colunas só para testar, atualize no banco de dados e salve, caso contrário irá dar erro e não mostrará as colunas
    public static function SELECIONAR_SETOR(): string
    {
        $sql = 'SELECT      id, nome_setor
                FROM        tb_setor
                ORDER BY    nome_setor';

        return $sql;
    }

    public static function INSERIR_SETOR(): string
    {
        return 'INSERT INTO tb_setor (nome_setor) VALUES (?)';
        
    }

     public static function ALTERAR_SETOR(): string
     {
        $sql = 'UPDATE tb_setor
                   SET nome_setor = ?
                 WHERE id = ?';

        return $sql;
    }

    public static function EXLUIR_SETOR(): string{
        $sql = 'DELETE FROM tb_setor WHERE id = ?';
        return $sql;
    }


}
