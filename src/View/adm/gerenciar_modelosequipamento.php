<?php
include_once dirname(__DIR__, 2) . '/Resource/dataview/modelo_equipamento_dataview.php';
?>
<!DOCTYPE html>
<html>

<head>
    <?php
    include_once PATH . 'Template/_includes/_head.php';
    ?>

</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
    <!-- Site wrapper -->
    <div class="wrapper">

        <?php
        include_once PATH . 'Template/_includes/_topo.php';
        include_once PATH . 'Template/_includes/_menu.php';
        ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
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
                        <h3>Gerenciar modelo de equipamento</h3>

                        <h6>Aqui você gerencia todos os modelos de equipamentos cadastrados</h6>


                    </div>
                    <div class="card-body">
                        <form method="post" action="gerenciar_modelosequipamento.php" id="formCAD">
                            <div class="form-group">

                                <label>Nome do modelo</label>
                                <input maxlength="30" type="text" class="form-control obg" placeholder="Digite aqui..." name="tipomodelo" id="tipomodelo">

                            </div>

                            <button type="button" class="btn btn-success" onclick="return CadastrarModeloEquipamento('formCAD')" name="btn_gravar">Gravar</button>

                        </form>

                    </div>
                    <hr>
                    <div class="card-body">

                        <div class="card">
                            <div class="card-header bg-light"><!-- Adiciona um tom de cinza claro -->

                                <h6 class="card-title">Modelos cadastrados</h6>


                            </div>
                            <div class="card-body"> <!-- Organiza a tabela adicionando um espaço do título da tabela e o seu conteúdo -->
                                <div class="row"> <!-- Ainda não sei -->
                                    <div class="col-12"> <!-- Largura da tabela -->
                                        <div class="card"> <!-- Contornos da tabela? -->


                                            <div class="card-body table-responsive p-0">
                                                <table id="tableResult" class="table table-hover table-bordered table-striped"> <!-- Configura a tabela, altera as cores das linhas (Cinza e outra Branca) e configura para escurecer mais quando passar o mouse em cima da linha-->
                                                    <thead>
                                                        <tr>
                                                            <th>Nome do Modelo</th>
                                                            <th>Ação</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Nome</td>
                                                            <td>
                                                                <a href="#" class="btn btn-warning btn-xs">Alterar</a>
                                                                <a href="#" class="btn btn-danger btn-xs">Excluir</a>
                                                            </td>


                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                            <!-- /.card-body -->
                                        </div>
                                        <!-- /.card -->
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
                <!-- /.card -->

            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <form id="formAlt" method="post" action="gerenciar_modelosequipamento.php">
            <!-- /.content-wrapper -->

            <?php include_once 'modais/alterar-modelo.php' ?>
            <?php include_once 'modais/excluir.php' ?>
        </form>
        <!-- Se tivesse um campo de digitação(input) na modal excluir então irá precisar de um fomr id próprio, então não precisa validar nada -->

        <!-- /.content-wrapper -->

        <?php include_once PATH . 'Template/_includes/_footer.php'; ?>

        <!-- Control Sidebar -->
         
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    <?php
    include_once PATH . 'Template/_includes/_scripts.php';
    include_once PATH . 'Template/_includes/_msg.php';
    ?>

    <script src="../../Resource/ajax/modelo_equipamento_ajax.js"></script>
    <script>
        ConsultarModelo();
    </script>




</body>

</html>