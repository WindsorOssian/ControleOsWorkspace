<?php

use Src\Public\Util;

include_once dirname(__DIR__, 2) . '/Resource/dataview/usuario_dataview.php';

// echo '<pre>';
// print_r($dados);
// echo '</pre>';
?>
<!DOCTYPE html>
<html>

<head>
    <?php
    include_once PATH . 'Template/_includes/_head.php';
    ?>
    <!-- Colocamos no head e assim irá conectar sem precisar dessa linha <link rel="stylesheet" href="../../Template/dist/css/controleos.css"> -->
</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
    <!-- Site wrapper -->
    <div class="wrapper">

        <?php
        include_once PATH . 'Template/_includes/_topo.php';
        include_once PATH . 'Template/_includes/_menu.php';
        ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper"> <!-- Envolve todo o conteúdo da página. -->
            <!-- Content Header (Page header) -->
            <section class="content-header"> <!-- Altura acima do Alocar equipamento, nessa linha regula a altura do conteúdo em relação ao topo -->
                <div class="container-fluid"> <!-- Ajusta a largura ao tamanho da tela.  -->
                    <div class="row mb-2"> <!-- Ajudam a organizar o layout em colunas. Cria uma linha para organizar o layout em colunas e adiciona espaçamento inferior. -->
                        <div class="col-sm-6"> <!-- Para celulares: Altura acima do Alocar equipamento, nessa linha regula a altura do conteúdo em relação ao topo -->

                        </div>

                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">

                <!-- Default box -->
                <div class="card">
                    <div class="card-header">
                        <h3>Alterar Usuário</h3>

                        <h6>Aqui você pode alterar o usuário</h6>


                    </div>
                    <div class="card-body">
                        <form method="post" id="formCAD" action="alterar_usuario.php">

                        <input type="hidden" id="cod_usuario" value="<?= $dados['usuario_id'] ?>">
                        <input type="hidden" id="cod_endereco" value="<?= $dados['endereco_id'] ?>">
                        <input type="hidden" id="tipo_usuario" value="<?= $dados['tipo_usuario'] ?>">


                            <div class="form-group">


                                <label>Tipo de usuário: <?= Util::MostrarTipoUsuario($dados['tipo_usuario']) ?></label>


                                <div id="divDadosUsuario">

                                    <div class="row">
                                        <div class="form-group col-md-9">
                                            <label>Nome</label>
                                            <input value="<?= $dados['nome_usuario'] ?>" type="text" name="nome" id="nome" class="form-control obg" placeholder="Digite aqui o Nome...">

                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Telefone</label>
                                            <input value="<?= $dados['tel_usuario'] ?>" type="text" name="telefone" id="telefone" class="form-control cel num obg" placeholder="Digite aqui o Telefone...">

                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>CPF</label>
                                            <input value="<?= $dados['cpf_usuario'] ?>" type="text" onblur="validarCpf(this.value)" name="cpf" id="cpf" class="form-control cpf num obg" placeholder="Digite aqui o CPF...">

                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>E-mail</label>
                                            <input value="<?= $dados['email_usuario'] ?>" onchange="VerificarEmailDuplicado(this.value)" type="text" name="email" id="email" class="form-control obg" placeholder="Digite aqui o E-mail...">
                                            <!-- onblur sempre vai disparar o evento quando tira o foco -->
                                            <!-- onchange é disparado quando o valor do elemento é alterado -->
                                        </div>
                                    </div>

                                </div>


                                <?php if ($dados['tipo_usuario'] == USUARIO_FUNCIONARIO) { ?>
                                    <!-- <div id="divUsuarioFuncionario" style="display: none;"> -->

                                    <div>
                                        <label>Setor</label>
                                        <select class="form-control" name="setor" id="setor">
                                            <!-- Vai ocorrer um loop no qual irá comparar o ID DE SETOR que está vindo do usuario com o ID DE SETOR presente no banco de dados, até localizar o mesmo ID e pré selecionar ele. -->
                                            <?php foreach ($setores as $item) { ?>
                                                <option value="<?= $item['id'] ?>" <?= $item['id'] == $dados['setor_id'] ? 'selected' : '' ?> ><?= $item['nome_setor'] ?></option>
                                            <?php } ?>

                                        </select>

                                    </div>

                                    <br>
                                    <!-- </div> -->
                                <?php } ?>


                                <?php if ($dados['tipo_usuario'] == USUARIO_TECNICO) { ?>
                                    <!-- <div id="divUsuarioTecnico" style="display: none;"> -->

                                    <label>Nome da empresa</label>
                                    <input value="<?= $dados['nome_empresa'] ?>" type="text" name="empresa" id="empresa" class="form-control" placeholder="Digite aqui o Nome da Empresa...">
                                    <br>

                                    <!-- </div> -->
                                <?php } ?>


                                <!-- <div id="divDadosEndereco" style="display: none;"> -->

                                <label>CEP</label>
                                <input value="<?= $dados['cep'] ?>" type="text" onblur="pesquisaCep(this.value)" name="cep" id="cep" class="form-control cep num obg" placeholder="Digite aqui o CEP...">
                                <br>

                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Rua</label>
                                        <input value="<?= $dados['rua'] ?>" type="text" name="rua" id="rua" class="form-control obg" placeholder="Digite aqui a Rua...">

                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Bairro</label>
                                        <input value="<?= $dados['bairro'] ?>" type="text" name="bairro" id="bairro" class="form-control obg" placeholder="Digite aqui o Bairro...">

                                    </div>
                                </div>


                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Estado</label>
                                        <input value="<?= $dados['sigla_estado'] ?>" type="text" disabled name="estado" id="estado" class="form-control obg" placeholder="Digite o CEP(preenchimento automático)">

                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Cidade</label>
                                        <input value="<?= $dados['nome_cidade'] ?>" type="text" disabled name="cidade" id="cidade" class="form-control obg" placeholder="Digite o CEP(preenchimento automático)">

                                    </div>
                                </div>

                                <!-- </div> -->


                            </div>

                            <button id="btn_alterar" type="button" class="btn btn-success" name="btn_alterar" onclick="AlterarUsuario('formCAD')">Alterar</button>

                        </form>
                    </div>

                </div>


            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <?php include_once PATH . 'Template/_includes/_footer.php'; ?>

        <!-- Control Sidebar -->

        <aside class="control-sidebar control-sidebar-dark">
            <!-- Tira a barra do lado para descer a tela ou não -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    <?php
    include_once PATH . 'Template/_includes/_scripts.php'; // Aqui chama o arquivo do funcoes.js e no funcoes.js tem a maior parte das funções do arquivo.
    include_once PATH . 'Template/_includes/_msg.php';
    ?>

    <script src="../../Resource/js/buscar_cep.js"></script>
    <script src="../../Template/mask/jquery.mask.min.js"></script>
    <script src="../../Template/mask/mask.js"></script>
    <script src="../../Resource/ajax/usuario_ajax.js"></script>
    <script src="../../Resource/ajax/setor_ajax.js"></script>

    <script src="../../Resource/js/enterFocus.js"></script>
    <script>
        ativarEnterParaProximoCampo(); // Pode passar seletor personalizado se quiser
    </script>


</body>

</html>