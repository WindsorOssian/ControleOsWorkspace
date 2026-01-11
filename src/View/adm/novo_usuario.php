<?php
include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Src\Public\Util;

Util::VerificarLogado();
include_once dirname(__DIR__, 2) . '/Resource/dataview/usuario_dataview.php';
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
                        <h3>Novo Usuário</h3>

                        <h6>Aqui você insere um novo usuário</h6>


                    </div>
                    <div class="card-body">
                        <form method="post" id="formCAD" action="novo_usuario.php">
                            <div class="form-group">


                                <label>Escolha o tipo de usuário</label>
                                <select class="form-control" name="tipo" id="tipo" onchange="CarregarCamposUsuario(this.value)"> <!-- Chama a função no evento onchange e passa o valor dentro do () -->
                                    <option value="">Selecione</option>
                                    <option value="<?= USUARIO_ADM ?>">Administrador</option>
                                    <option value="<?= USUARIO_FUNCIONARIO ?>">Funcionário</option>
                                    <option value="<?= USUARIO_TECNICO ?>">Técnico</option>
                                </select>
                                <br>

                                <div id="divDadosUsuario" style="display: none;">

                                    <div class="row">
                                        <div class="form-group col-md-9">
                                            <label>Nome</label>
                                            <input maxlength="50" type="text" onblur="validarNome($(this))" name="nome_usuario" id="nome_usuario" class="form-control obg" placeholder="Digite aqui o Nome...">

                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Telefone</label>
                                            <input maxlength="18" type="text" name="telefone" id="telefone" class="form-control cel num obg" placeholder="Digite o telefone com DDD (mínimo 10 dígitos)...">

                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>CPF</label>
                                            <input maxlength="11" type="text" onblur="VerificarCPFDuplicado(this.value)" name="cpf" id="cpf" class="form-control cpf num obg" placeholder="Digite aqui o CPF...">

                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>E-mail</label>
                                            <input maxlength="50" onchange="VerificarEmailDuplicado(this.value)" type="text" name="email" id="email" class="form-control obg" placeholder="Digite aqui o E-mail...">
                                            <!-- onblur sempre vai disparar o evento quando tira o foco -->
                                            <!-- onchange é disparado quando o valor do elemento é alterado -->
                                        </div>
                                    </div>

                                </div>

                                <div id="divUsuarioFuncionario" style="display: none;">

                                    <div>
                                        <label>Setor</label>
                                        <select class="form-control" name="setor" id="setor">
                                            <option value="">Selecione</option>

                                        </select>

                                    </div>
                                    <br>
                                </div>

                                <div id="divUsuarioTecnico" style="display: none;">

                                    <label>Nome da empresa</label>
                                    <input maxlength="45" type="text" name="empresa" id="empresa" class="form-control" placeholder="Digite aqui o Nome da Empresa...">
                                    <br>

                                </div>

                                <div id="divDadosEndereco" style="display: none;">

                                    <label>CEP</label>
                                    <input maxlength="8" type="text" onblur="pesquisaCep(this.value)" name="cep" id="cep" class="form-control cep num obg" placeholder="Digite aqui o CEP...">
                                    <br>

                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Rua</label>
                                            <input maxlength="45" type="text" onblur="validarRua($(this))" name="rua" id="rua" class="form-control obg" placeholder="Digite aqui a Rua e o número da casa...">

                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Bairro</label>
                                            <input maxlength="45" type="text" onblur="validarBairro($(this))" name="bairro" id="bairro" class="form-control obg" placeholder="Digite aqui o Bairro...">

                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Estado</label>
                                            <input maxlength="45" type="text" onblur="validarEstado($(this))" disabled name="estado" id="estado" class="form-control obg" placeholder="Digite o CEP(preenchimento automático)">

                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Cidade</label>
                                            <input maxlength="45" type="text" onblur="validarCidade($(this))" disabled name="cidade" id="cidade" class="form-control obg" placeholder="Digite o CEP(preenchimento automático)">

                                        </div>
                                    </div>

                                </div>


                            </div>

                            <button type="button" id="btn_cadastrar" style="display: none;" class="btn btn-success" name="btn_cadastrar" onclick="CadastrarUsuario('formCAD')">Cadastrar</button>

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
    include_once PATH . 'Template/_includes/_scripts.php';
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