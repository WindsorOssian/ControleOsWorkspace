<?php

namespace Src\Model\SQL;

class EQUIPAMENTO_SQL
{
    public static function INSERIR_EQUIPAMENTO()
    {
        $sql = 'INSERT INTO tb_equipamento
                (identificacao, descricao, situacao, tipo_id, modelo_id)
                VALUES (?,?,?,?,?)';

        return $sql;
    }


    public static function ALTERAR_EQUIPAMENTO()
    {
        $sql = 'UPDATE tb_equipamento
                SET    identificacao = ?, 
                       descricao = ?, 
                       tipo_id = ?, 
                       modelo_id = ?
                WHERE  id = ?';

        return $sql;
        // UPDATE nome_da_tabela
        // SET coluna1 = novo_valor1, coluna2 = novo_valor2, ...
        // WHERE condição;
    }




    public static function FILTRAR_EQUIPAMENTO($idTipo, $idModelo)
    {
        $sql = 'SELECT      eq.id as equipamento_id,
	                        identificacao,
                            descricao,
                            eq.situacao,
                            data_descarte,
                            motivo_descarte,
		                    nome_modelo,
                            nome_tipo,
                (SELECT count(*) FROM tb_alocar AS al WHERE al.equipamento_id = eq.id AND al.situacao != ?) AS esta_alocado
                From        tb_equipamento as eq
                INNER JOIN  tb_modelo as mo
		        ON          eq.modelo_id = mo.id
                INNER JOIN  tb_tipo as ti
		        ON          eq.tipo_id = ti.id';

        if ($idTipo != '' && $idModelo != '') { //  .= é receber ele mesmo e mais o da vez
            $sql =  $sql . ' WHERE eq.modelo_id = ? AND eq.tipo_id = ?';  // Deixa o espaço antes do where se não irá concatenar com o item de cima
        } else if ($idTipo == '' && $idModelo != '') {
            $sql =  $sql . ' WHERE eq.modelo_id = ?';
        } else if ($idTipo != '' && $idModelo == '') {
            $sql =  $sql . ' WHERE eq.tipo_id = ?';
        }
        // E quando os dois estiverem varios, prevalece o $sql sem ter feito nenhum filtro
        return $sql;
    }


    public static function EXCLUIR_EQUIPAMENTO()
    {

        $sql = 'DELETE 
                FROM  tb_equipamento
                WHERE id = ?';
        return $sql;
    }


    public static function DETALHAR_EQUIPAMENTO()
    {
        // Pegue as informações combase no banco de dados
        $sql = 'SELECT id, 
                       identificacao, 
                       descricao, 
                       situacao, 
                       tipo_id, 
                       modelo_id
                FROM   tb_equipamento
                WHERE  id = ?';

        return $sql;
    }

    public static function DESCARTE_EQUIPAMENTO()
    {
        $sql = 'UPDATE tb_equipamento
                SET    data_descarte = ?, 
                       motivo_descarte = ?,
                       situacao = ?
                WHERE  id = ?';

        return $sql;
        // UPDATE nome_da_tabela
        // SET coluna1 = novo_valor1, coluna2 = novo_valor2, ...
        // WHERE condição;
    }

    public static function SELECIONAR_EQUIPAMENTOS_NAO_ALOCADOS()
    { // Não é boas praticas deixar números fixos
        $sql = '	SELECT eq.id AS equipamento_id,
	                       eq.identificacao,
                           ti.nome_tipo,
		                   mo.nome_modelo
                      FROM tb_equipamento AS eq
                INNER JOIN tb_tipo AS ti
		                ON eq.tipo_id = ti.id
                INNER JOIN tb_modelo AS mo
		                ON eq.modelo_id = mo.id
	                 WHERE eq.situacao = ?
	                   AND eq.id NOT IN (
                    SELECT equipamento_id
	                  FROM tb_alocar
                     WHERE situacao != ?);';

        return $sql;
    }

    public static function ALOCAR_EQUIPAMENTO()
    { // Preencher conforme a tabela e coluna do banco de dados
        $sql = 'INSERT INTO tb_alocar
                (data_alocar, situacao, setor_id, equipamento_id)
                VALUES (?,?,?,?)';

        return $sql;
    }

    public static function EQUIPAMENTOS_ALOCADOS_SETOR()
    {

        $sql = 'SELECT eq.id AS equipamento_id,
			           eq.identificacao,
			           ti.nome_tipo,
			           mo.nome_modelo,
			           al.id AS alocar_id,
			           al.data_alocar
	              FROM tb_equipamento AS eq
            INNER JOIN tb_tipo AS ti
                    ON eq.tipo_id = ti.id
            INNER JOIN tb_modelo AS mo
		            ON eq.modelo_id = mo.id
            INNER JOIN tb_alocar AS al
		            ON al.equipamento_id = eq.id
	             WHERE al.setor_id = ?
                   AND al.data_remocao IS NULL
                   AND al.situacao = ?';

        return $sql;
    }

    public static function REMOVER_EQUIPAMENTO_SETOR()
    {
        $sql = 'UPDATE tb_alocar
                   SET data_remocao = ?,
                       situacao = ?
                 WHERE id = ?';
        
        return $sql;
    }
}
