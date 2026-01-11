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

        public static function ATENDER_CHAMADO(): string
        {

                $sql = 'UPDATE tb_chamado
                           SET data_atendimento = ?,
                               hora_atendimento = ?,
                               tecnico_atendimento_id = ?
                         WHERE id = ?';

                return $sql;
        }

        public static function FINALIZAR_CHAMADO(): string
        {

                $sql = 'UPDATE tb_chamado
                           SET data_encerramento = ?,
                               hora_encerramento = ?,
                               laudo = ?,
                               tecnico_finalizar_id = ?
                         WHERE id = ?';

                return $sql;
        }

        public static function ATUALIZAR_ALOCAMENTO(): string
        {
                $sql = 'UPDATE tb_alocar
                           SET situacao = ?
                         WHERE id = ?';

                return $sql;
        }

        public static function FILTRAR_CHAMADO($situacao, $setor) // Para adaptar para o técnico utilizamos o $setor
        {   // Popular o dados do equipamento na modal
                $sql = 'SELECT chamado.id AS chamado_id,
                       tipo.nome_tipo,
                       modelo.nome_modelo,
                       equip.identificacao,
                       -- Popular o resto dos campos
                       DATE_FORMAT(chamado.data_abertura, "%d/%m/%Y") AS data_abertura,
                       chamado.hora_abertura,
		       chamado.problema,
                       DATE_FORMAT(chamado.data_atendimento, "%d/%m/%Y") AS data_atendimento,
                       chamado.hora_atendimento,
                       DATE_FORMAT(chamado.data_encerramento, "%d/%m/%Y") AS data_encerramento,
                       chamado.hora_encerramento,
                       chamado.laudo,
                       chamado.alocar_id, -- Para atualizar o alocamento
                       usuario_tec_atend.nome_usuario AS tecnico_atendimento,
                       usuario_tec_final.nome_usuario AS tecnico_finalizado,
                       -- Funcionario que iniciou o atendimento
                       usuario_func.nome_usuario AS funcionario                   
                  FROM tb_chamado AS chamado
                  -- Obrigatório os inner join, as que não estão marcadas no mysql é left join
                  -- Aqui estamos focando no chamado
            INNER JOIN tb_funcionario AS func -- Criando apelido agora, mesmo nao tendo mencionado antes
                    ON chamado.funcionario_id = func.usuario_id -- Aqui eu vinculo o chamado do funcionario_id com o fun.usuario_id    Seria identificar que os dois id são do mesmo usuario
            INNER JOIN tb_usuario AS usuario_func     
                    ON func.usuario_id = usuario_func.id -- Aqui vincula o id da tabela do funcionario com o id da tabela do usuario
                  -- Campo para o Alocar aonde pegaremos o tipo, modelo e equipamento
            INNER JOIN tb_alocar AS alo
                    ON chamado.alocar_id = alo.id
            INNER JOIN tb_equipamento AS equip
                    ON alo.equipamento_id = equip.id
            INNER JOIN tb_tipo AS tipo
                    ON equip.tipo_id = tipo.id
            INNER JOIN tb_modelo AS modelo
                    ON equip.modelo_id = modelo.id
                  -- Campos opcionais para trazer na pesquisa LEFT JOIN
                  -- O tecnico que atendeu
            LEFT JOIN tb_tecnico AS tec_atend
                   ON chamado.tecnico_atendimento_id = tec_atend.usuario_id -- Não importa a ordem desde que mantenha os valores
            LEFT JOIN tb_usuario AS usuario_tec_atend -- Nesse caso precisamos criar outro apelido, pois o primeiro era para o funcionario, agora é para o tecnico assim iremos pegar o nome dele
                   ON tec_atend.usuario_id = usuario_tec_atend.id
                   -- Campos opcionais para trazer na pesquisa LEFT JOIN
                   -- O tecnico que finalizou
            LEFT JOIN tb_tecnico AS tec_finaliza -- Necessita outro apelido para o que finalizou mesmo sendo o mesmo usuario    
                   ON chamado.tecnico_finalizar_id = tec_finaliza.usuario_id
            LEFT JOIN tb_usuario AS usuario_tec_final
                   ON tec_finaliza.usuario_id = usuario_tec_final.id';

                switch ($situacao) { // O .= significa que ele recebe ele mesmo
                        case SITUACAO_CHAMADO_AGUARDANDO_ATENDIMENTO: // Nesse caso o atendimento não foi iniciado por isso o id do tec é nulo
                                $sql .= ' WHERE chamado.tecnico_atendimento_id IS NULL ' . ($setor ? ' AND alo.setor_id = ?' : ''); // Se o setor é vazio então mantém vazio, se ele não for vazio, adiciona o alo.setor_id e concatena com chamado.tecnico_atendimento_id
                                break; // Se o setor estiver vazio, nada é adicionado depois. Se ele não estiver vazio, adiciona AND alo.setor_id = ? à cláusula já existente de tecnico_atendimento_id

                        case SITUACAO_CHAMADO_EM_ATENDIMENTO: // Nesse caso o atendimento foi iniciado por isso o id do tec existe e o tec finalizou não existe
                                $sql .= ' WHERE chamado.tecnico_atendimento_id IS NOT NULL AND chamado.tecnico_finalizar_id IS NULL ' . ($setor ? ' AND alo.setor_id = ?' : '');
                                break;

                        case SITUACAO_CHAMADO_FINALIZADO: // Nesse caso o atendimento foi iniciado por isso o id do tec existe e o tec finalizou não existe
                                $sql .= ' WHERE chamado.tecnico_finalizar_id IS NOT NULL ' . ($setor ? ' AND alo.setor_id = ?' : '');
                                break;

                        default: // Quando não cai em nenhum opção, é essa que acontece
                                $sql .= ($setor ? ' WHERE alo.setor_id = ? ' : ''); // Se estiver com algo adiciona o alo.setor_id, caso contrario deixa vazio
                                break;
                }
                // Interpolação das strings = Leitura da variavel entre as aspas
                // Tiramos o empty para testar ele como boleano por causa do FiltrarChamadoMODEL
                return $sql;
        }

        public static function DETALHAR_CHAMADO()
        {   // Popular o dados do equipamento na modal
                $sql = 'SELECT tipo.nome_tipo,
                       modelo.nome_modelo,
                       equip.identificacao,
                       -- Popular o resto dos campos
                       DATE_FORMAT(chamado.data_abertura, "%d/%m/%Y") AS data_abertura,
                       chamado.hora_abertura,
		       chamado.problema,
                       DATE_FORMAT(chamado.data_atendimento, "%d/%m/%Y") AS data_atendimento,
                       chamado.hora_atendimento,
                       DATE_FORMAT(chamado.data_encerramento, "%d/%m/%Y") AS data_encerramento,
                       chamado.hora_encerramento,
                       chamado.laudo,
                       chamado.alocar_id, -- Para atualizar o alocamento
                       chamado.id AS id_chamado, -- Para popular a modal detalher_chamado adicionamos essa linha
                       usuario_tec_atend.nome_usuario AS tecnico_atendimento,
                       usuario_tec_final.nome_usuario AS tecnico_finalizado,
                       -- Funcionario que iniciou o atendimento
                       usuario_func.nome_usuario AS funcionario                   
                  FROM tb_chamado AS chamado
                  -- Obrigatório os inner join, as que não estão marcadas no mysql é left join
                  -- Aqui estamos focando no chamado
            INNER JOIN tb_funcionario AS func -- Criando apelido agora, mesmo nao tendo mencionado antes
                    ON chamado.funcionario_id = func.usuario_id -- Aqui eu vinculo o chamado do funcionario_id com o fun.usuario_id    Seria identificar que os dois id são do mesmo usuario
            INNER JOIN tb_usuario AS usuario_func     
                    ON func.usuario_id = usuario_func.id -- Aqui vincula o id da tabela do funcionario com o id da tabela do usuario
                  -- Campo para o Alocar aonde pegaremos o tipo, modelo e equipamento
            INNER JOIN tb_alocar AS alo
                    ON chamado.alocar_id = alo.id
            INNER JOIN tb_equipamento AS equip
                    ON alo.equipamento_id = equip.id
            INNER JOIN tb_tipo AS tipo
                    ON equip.tipo_id = tipo.id
            INNER JOIN tb_modelo AS modelo
                    ON equip.modelo_id = modelo.id
                  -- Campos opcionais para trazer na pesquisa LEFT JOIN
                  -- O tecnico que atendeu
            LEFT JOIN tb_tecnico AS tec_atend
                   ON chamado.tecnico_atendimento_id = tec_atend.usuario_id -- Não importa a ordem desde que mantenha os valores
            LEFT JOIN tb_usuario AS usuario_tec_atend -- Nesse caso precisamos criar outro apelido, pois o primeiro era para o funcionario, agora é para o tecnico assim iremos pegar o nome dele
                   ON tec_atend.usuario_id = usuario_tec_atend.id
                   -- Campos opcionais para trazer na pesquisa LEFT JOIN
                   -- O tecnico que finalizou
            LEFT JOIN tb_tecnico AS tec_finaliza -- Necessita outro apelido para o que finalizou mesmo sendo o mesmo usuario    
                   ON chamado.tecnico_finalizar_id = tec_finaliza.usuario_id
            LEFT JOIN tb_usuario AS usuario_tec_final
                   ON tec_finaliza.usuario_id = usuario_tec_final.id
                   WHERE chamado.id = ?';

                return $sql;
        }


        public static function NUMEROS_CHAMADOS_ATUAL()
        {
                // Para ver a quantidade de chamados aguardando, atendidos e encerrados
                $sql = 'SELECT
                        (SELECT count(id) FROM tb_chamado WHERE tecnico_atendimento_id IS NULL) AS qtd_aguardando,
                        (SELECT count(id) FROM tb_chamado WHERE tecnico_atendimento_id IS NOT NULL AND tecnico_finalizar_id IS NULL) AS qtd_em_atendimento,
                        (SELECT count(id) FROM tb_chamado WHERE tecnico_finalizar_id IS NOT NULL) AS qtd_encerrado,
                        (SELECT COUNT(id) FROM tb_equipamento WHERE data_descarte IS NOT NULL) AS qtd_descartados';      // Achei interessante, seria útil o adm saber a quantidade de equipamentos descartados.   
                return $sql;
        }
}
