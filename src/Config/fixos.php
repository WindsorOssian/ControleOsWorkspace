<?php

define('PATH', $_SERVER['DOCUMENT_ROOT'] . '/ControleOs/src/');
// echo PATH; Faz com que apareça a constante definida, não mostrou a pasta Config/, porque a constante PATH (/ControleOs/src/) = Pasta do servidor
// Uma variável constante, no caso estabelece uma variável constante e o caminho para raiz do projeto.
// Serve para quando a pessoa resolver mudar o caminho da raiz do projeto

// Usamos para LogErro

// FLAG
const SITUACAO_ATIVO = 1;  // int
const SITUACAO_INATIVO = 0; // int
const SITUACAO_DESCARTADO = 0; // smallint
const SITUACAO_ATIVO_E_ALOCADO = 3;
const SITUACAO_INATIVAVEL = 100;

// Verificar CPF com exceção do próprio usuário (ao alterar)
const VERIFICAR_CPF_EDICAO = -99;
// Verificar EMAIL com exceção do próprio usuário (ao alterar)
const VERIFICAR_EMAIL_EDICAO = -98;

// FLAG ALOCAMENTO
const SITUACAO_EQUIPAMENTO_ALOCADO = 1;
const SITUACAO_EQUIPAMENTO_REMOVIDO = 2;
const SITUACAO_EQUIPAMENTO_MANUTENCAO = 3;

// Tipos de Usuário
const USUARIO_ADM = 1;
const USUARIO_FUNCIONARIO = 2;
const USUARIO_TECNICO = 3;

// Funções USUARIO
const CADASTRAR_USUARIO = "CadastrarUsuario";
const ALTERAR_USUARIO = "AlterarUsuario";
const ALTERAR_STATUS_USUARIO = "AlterarStatusUsuario";
const ALTERAR_SENHA_USUARIO = "AlterarSenhaUsuario";

// Funções do Equipamento
const CADASTRAR_TIPO_EQUIPAMENTO = "CadastrarTipoEquipamento";
const ALTERAR_TIPO_EQUIPAMENTO = "AlterarTipoEquipamento";
const EXCLUIR_TIPO_EQUIPAMENTO = "ExcluirTipoEquipamento";

// Funções do Modelo
const CADASTRAR_MODELO_EQUIPAMENTO = "CadastrarModeloEquipamento";
const ALTERAR_MODELO_EQUIPAMENTO = "AlterarModeloEquipamento";
const EXCLUIR_MODELO_EQUIPAMENTO = "ExcluirModeloEquipamento";

// Funções do Cadastrar Equipamento
const CADASTRAR_EQUIPAMENTO = "CadastrarEquipamento";
const ALTERAR_EQUIPAMENTO = "AlterarEquipamento";
const EXCLUIR_EQUIPAMENTO = "ExcluirEquipamento";
const DESCARTE_EQUIPAMENTO = "DescarteEquipamento";
const ALOCAR_EQUIPAMENTO = "AlocarEquipamento";
const REMOVER_ALOCAR_EQUIPAMENTO = "RemoverEquipamentoSetor";

// Funções TELA
const ESTADO_TELA_NOVO = 'Novo';
const ESTADO_TELA_ALTERAR = 'Alterar';

// Chamado
const ABRIR_CHAMADO = 'AbrirChamado';
const ATENDER_CHAMADO = 'AtenderChamado';
const FINALIZAR_CHAMADO = 'FinalizarChamado';

// Cadastrar Setor
//FUNÇÕES SETOR
const CADASTRAR_SETOR = "CadastrarSetor";
const ALTERAR_SETOR = "AlterarSetor";
const EXCLUIR_SETOR = "ExcluirSetor";

// ---------------
// FLAG SITUACAO CHAMADO
const SITUACAO_CHAMADO_AGUARDANDO_ATENDIMENTO = 1;
const SITUACAO_CHAMADO_EM_ATENDIMENTO = 2;
const SITUACAO_CHAMADO_FINALIZADO = 3;

// CHAVE SECRETA JWT
const SECRET = "turmaavancado20252026";

// BLINDAGEM DO TOKEN
const NAO_AUTORIZADO = -1000;