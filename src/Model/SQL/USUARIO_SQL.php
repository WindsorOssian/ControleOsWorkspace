<?php

namespace Src\Model\SQL;

class USUARIO_SQL
{

    public static function VERIFICAR_EMAIL(): string
    {
        $sql = 'SELECT count(email_usuario) AS contar_email 
                FROM tb_usuario
                WHERE email_usuario = ?';

        return $sql;
    }

    public static function CADASTRAR_ESTADO(): string
    {
        $sql = 'INSERT INTO tb_estado (sigla_estado)
                     VALUES (?)';
        return $sql;
    }

    public static function CADASTRAR_CIDADE(): string
    {
        $sql = 'INSERT INTO tb_cidade (nome_cidade, estado_id)
                     VALUES (?,?)';

        return $sql;
    }

    public static function CADASTRAR_ENDERECO(): string
    {
        $sql = 'INSERT INTO tb_endereco (rua, bairro, cep, usuario_id, cidade_id)
                     VALUES (?,?,?,?,?)';

        return $sql;
    }

    public static function CADASTRAR_USUARIO(): string
    {
        $sql = 'INSERT INTO tb_usuario (nome_usuario, tipo_usuario, email_usuario, cpf_usuario, senha_usuario, status_usuario, tel_usuario)
                     VALUES (?,?,?,?,?,?,?)';
        return $sql;
    }

    public static function CADASTRAR_USUARIO_TECNICO(): string
    {
        $sql = 'INSERT INTO tb_tecnico (usuario_id, nome_empresa)
                     VALUES (?,?)';
        return $sql;
    }

    public static function CADASTRAR_USUARIO_FUNCIONARIO(): string
    {
        $sql = 'INSERT INTO tb_funcionario (usuario_id, setor_id)
                     VALUES (?,?)';
        return $sql;
    }

    public static function VERIFICAR_CIDADE_CADASTRADA(): string
    {
        $sql = 'SELECT ci.id AS id_cidade
                  FROM tb_cidade AS ci
            INNER JOIN tb_estado AS es
                    ON ci.estado_id = es.id
                 WHERE ci.nome_cidade = ?
                   AND es.sigla_estado = ?';

        return $sql;
    }

    public static function VERIFICAR_ESTADO_CADASTRADO(): string
    {
        $sql = 'SELECT id
                  FROM tb_estado
                 WHERE sigla_estado = ?';

        return $sql;
    }

    public static function FILTRAR_USUARIO(): string
    {
        // Em resumo esse código diz: "Considere apenas os registros da tabela tb_usuario cujo campo nome_usuario atenda a alguma condição"
        $sql = 'SELECT id, nome_usuario, tipo_usuario, status_usuario   -- SELECT: define quais colunas serão retornadas
                  FROM tb_usuario                                       -- FROM: indica de qual tabela os dados virão (tb_usuario)
                 WHERE nome_usuario                                     -- WHERE: especifica a coluna onde será feita a filtragem (nome_usuario)
                  LIKE ?';
        return $sql;
        // LIKE: Operador usado para buscar padrões (ex: nomes que comecem ou contenham certa string, como '%joão%', então os nomes "joaomario", "maria joão", "joãozinho", etc. Seriam encontrados)

    }

    // Método estático chamado ALTERAR_STATUS, que retorna uma string (um comando SQL)
    // Como é estático (static), pode ser chamado diretamente pela classe sem instanciar
    public static function ALTERAR_STATUS(): string
    {
        // Define a string SQL que será usada para atualizar o status de um usuário na tabela tb_usuario
        $sql = 'UPDATE tb_usuario           -- Diz ao banco que você quer alterar dados da tabela tb_usuario
                   SET status_usuario = ?   -- Indica qual coluna será alterada e que o novo valor virá como parâmetro
                 WHERE id = ?';             // Define qual linha (usuário) será alterada, com base no id

        // Os ? (placeholders) São os valores que serão preenchidos depois, com bindValue()
        // Retorna a string SQL para ser usada em outro lugar (geralmente em uma função de Model)
        return $sql;
    }

    public static function DETALHAR_USUARIO(): string
    {
        $sql = 'SELECT usu.id AS usuario_id,
                       usu.nome_usuario,        -- Nome do usuário
	                   usu.cpf_usuario,         -- CPF do usuário
	                   usu.email_usuario,       -- E-mail do usuário
                       usu.tel_usuario,         -- Telefone do usuário
                       usu.tipo_usuario,        -- Tipo (ex: admin, técnico, etc.)
                       en.rua,                  -- Rua do endereço
                       en.bairro,               -- Bairro do endereço
                       en.cep,                  -- CEP do endereço
                       en.id AS endereco_id,    -- ID do endereço (renomeado como endereco_id, pois havia varias tabelas com ID)
                       en.cidade_id,            -- ID da cidade (chave estrangeira)
                       cid.nome_cidade,         -- Nome da cidade
                       est.sigla_estado,        -- Sigla do estado (ex: SP, RJ)
                       tec.nome_empresa,        -- Nome da empresa do técnico (se for técnico)
                       fun.setor_id,            -- Setor do funcionário (se for funcionário)
                       se.nome_setor            -- Para usar o setor na API
                  FROM tb_usuario AS usu        -- Tabela principal: usuários (apelidada como "usu")
            -- Junta com a tabela de endereços: um usuário tem um endereço    
            INNER JOIN tb_endereco AS en        -- tb_endereco é apelidada como en
		            ON usu.id = en.usuario_id
            -- Junta com a cidade: um endereço pertence a uma cidade
            INNER JOIN tb_cidade AS cid         -- tb_tecnico é apelidada como tec
		            ON en.cidade_id = cid.id
            -- Junta com o estado: uma cidade pertence a um estado
            INNER JOIN tb_estado AS est
		            ON cid.estado_id = est.id
            -- Junta opcional (LEFT JOIN) com técnico: só existe se o usuário for um técnico
             LEFT JOIN tb_tecnico AS tec
		            ON usu.id = tec.usuario_id
            -- Junta opcional (LEFT JOIN) com funcionário: só existe se o usuário for funcionário
             LEFT JOIN tb_funcionario AS fun
		            ON usu.id = fun.usuario_id
            -- Para poder usar o setor no API
             LEFT JOIN tb_setor AS se
                    ON se.id = fun.setor_id     
	             WHERE usu.id = ?';

        return $sql;
    }

    public static function ALTERAR_USUARIO(): string
    {
        $sql = 'UPDATE tb_usuario
                   SET nome_usuario = ?,
                       email_usuario = ?,
                       cpf_usuario = ?,
                       tel_usuario = ?
                 WHERE id = ?';



        return $sql;
    }

    public static function ALTERAR_TECNICO(): string
    {
        $sql = 'UPDATE tb_tecnico
                   SET nome_empresa = ?
                 WHERE usuario_id = ?';

        return $sql;
    }

    public static function ALTERAR_FUNCIONARIO(): string
    {
        $sql = 'UPDATE tb_funcionario
                   SET setor_id = ?
                 WHERE usuario_id = ?';

        return $sql;
    }

    public static function ALTERAR_ENDERECO(): string
    {
        $sql = 'UPDATE tb_endereco
                   SET rua = ?,
                       bairro = ?,
                       cep = ?,
                       cidade_id = ?
                 WHERE id = ?';

        return $sql;
    }

    public static function VALIDAR_LOGIN()
    {

        $sql = 'SELECT us.id,
                       us.nome_usuario,
                       us.senha_usuario,
                       fu.setor_id
                    -- tec.nome_empresa
                  FROM tb_usuario AS us
             LEFT JOIN tb_funcionario AS fu
		            ON us.id = fu.usuario_id
             LEFT JOIN tb_tecnico AS tec
                    ON us.id = tec.usuario_id       
                 WHERE cpf_usuario = ?      -- CPF CORRETO
                   AND status_usuario = ?'; // E status ativo, se for inativo não pode

        return $sql;
    }

    public static function ALTERAR_SENHA()
    {

        $sql = 'UPDATE tb_usuario 
                   SET senha_usuario = ? 
                 WHERE id = ?';

        return $sql;
    }

    // Para Alterar a Senha precisamos buscar a senha no banco de dados
    public static function BUSCAR_SENHA()
    {
        $sql = 'SELECT senha_usuario
                  FROM tb_usuario
                 WHERE id = ?';

        return $sql;
    }

    // Depois vamos para usuario MODEL porque lá vamos usar esse SQL para comparar o cpf atual com a que o usuário digitou
    public static function BUSCAR_CPF()
    {
        $sql = 'SELECT count(cpf_usuario) AS contar_cpf
                  FROM tb_usuario
                 WHERE cpf_usuario = ?';

        return $sql;
    }

    // Novo método para verificar CPF com exceção do próprio usuário (ao alterar)
    public static function VERIFICAR_CPF_CADASTRADO_COM_EXCECAO(): string
    {
        // A query verifica se existe algum registro com o CPF (?), mas que o ID seja diferente do ID passado (?)
        $sql = 'SELECT count(id) 
            FROM tb_usuario
            WHERE cpf_usuario = ? 
            AND id <> ?'; // <-- A principal alteração é esta linha
        return $sql;
    }


    // ----------------------------------------------------------------------------
    // Novo método para verificar EMAIL com exceção do próprio usuário (ao alterar)
    public static function VERIFICAR_EMAIL_CADASTRADO_COM_EXCECAO(): string
    {
        $sql = 'SELECT count(id)
        FROM tb_usuario
        WHERE email_usuario = ?
        AND id <> ?';
        return $sql;
    }
}
