<?php
include_once dirname(__DIR__, 2) . '/Resource/dataview/setor_dataview.php';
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
                        <h3>Gerenciar Setores</h3>

                        <h6>Aqui você gerencia todos os setores cadastrados</h6>

                    </div>
                    <div class="card-body">
                        <form method="post" id="formCAD" action="gerenciar_setor.php">
                            <div class="form-group">

                                <label>Nome do tipo</label>
                                <input maxlength="30" type="text" class="form-control obg" placeholder="Digite aqui..." name="nome_setor" id="nome_setor">

                            </div>

                            <button type="button"  onclick="GravarSetor('formCAD')" class="btn btn-success" name="btn_cadastrar" id="btn_cadastrar">Gravar</button>
                            <!-- o return no button impede ir para o servidor -->
                        </form>

                    </div>
                    <hr>
                    <div class="card-body">

                        <div class="card">
                            <div class="card"><!-- Adiciona um tom de cinza claro -->

                                <h6 class="card-header bg-light">Tipos de setores</h6>


                            </div>
                            <div class="card-body"> <!-- Organiza a tabela adicionando um espaço do título da tabela e o seu conteúdo -->
                                <div class="row"> <!-- Ainda não sei -->
                                    <div class="col-12"> <!-- Largura da tabela -->
                                        <div class="card"> <!-- Contornos da tabela? -->


                                            <div class="card-body table-responsive p-0">
                                                <table id="tableResult" class="table table-hover table-bordered table-striped"> <!-- Configura a tabela, altera as cores das linhas (Cinza e outra Branca) e configura para escurecer mais quando passar o mouse em cima da linha-->
                                                    <!-- <thead>
                                                        <tr>
                                                            <th>Setores</th>
                                                            <th>Ação</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        
                                                            <tr>
                                                                <td></td>
                                                                <td>
                                                                    <a href="#" class="btn btn-warning btn-xs">Alterar</a>
                                                                    <a href="#" class="btn btn-danger btn-xs">Excluir</a>
                                                                </td>
                                                                

                                                            </tr>
                                                        
                                                    </tbody> -->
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
            <form id="formAlt" method="post" action="gerenciar_setor.php">

                <?php include_once 'modais/alterar-setor.php' ?>
                <?php include_once 'modais/excluir.php' ?>

            </form>
        </div>
        <!-- /.content-wrapper -->
        <?php include_once PATH . 'Template/_includes/_footer.php'; ?>
        
       
        <!-- Control Sidebar -->
        <!-- <aside class="control-sidebar control-sidebar-dark"> -->
            <!-- Control sidebar content goes here -->
        <!-- </aside> -->
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    <?php
    include_once PATH . 'Template/_includes/_scripts.php';
    include_once PATH . 'Template/_includes/_msg.php';
    ?>

    <script src="../../Resource/ajax/setor_ajax.js"></script>
    <script>
        ConsultarSetor();
    </script>

</body>

</html>