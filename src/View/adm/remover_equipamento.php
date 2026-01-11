<?php
include_once dirname(__DIR__, 3) . '/vendor/autoload.php';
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
                        <h3>Remover equipamento</h3>

                        <h6>Aqui você poderá remover seus equipamentos</h6>


                    </div>
                    <div class="card-body">
                        <form method="post" action="remover_equipamento.php">
                            <input type="hidden" value="tela_remover" id="tela">

                            <div class="form-group">

                                <label>Setor</label>
                                <select class="form-control obg" name="setor" id="setor" onchange="CarregarEquipamentosAlocados(this.value)">
                                    <!-- onchange="" Ao mudar ele vai chamar a função dentro dos aspas no caso seria o id do item selecionado -->


                                </select>

                            </div>

                            <!-- <button class="btn-btn-botaoazul" name="btn_gravar">Procurar</button> -->

                        </form>

                    </div>
                    <hr>
                    <div class="card-body" id="divResultado" style="display: none;"> <!-- Item para esconder o campo, cria uma id e faça isso id="divResultado" style="display: none;" -->


                        <div class="card">
                            <div class="card-header bg-light"><!-- Adiciona um tom de cinza claro -->

                                <h6 class="card-title">Lista de equipamentos deste setor</h6>


                            </div>
                            <div class="card-body"> <!-- Organiza a tabela adicionando um espaço do título da tabela e o seu conteúdo -->
                                <div class="row"> <!-- Ainda não sei -->
                                    <div class="col-12"> <!-- Largura da tabela -->
                                        <div class="card"> <!-- Contornos da tabela? -->

                                            <div class="card-body table-responsive p-0">
                                                <table id="tableResult" class="table table-hover table-bordered table-striped"> <!-- Configura a tabela, altera as cores das linhas (Cinza e outra Branca) e configura para escurecer mais quando passar o mouse em cima da linha-->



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

        <!-- Já que usa pelo AJAX não precisa do form -->

        <?php include_once 'modais/excluir.php' ?>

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

    <script src="../../Resource/ajax/setor_ajax.js"></script>
    <script src="../../Resource/ajax/equipamento_ajax.js"></script>
    <script>
        CarregarSetores();
    </script>

</body>

</html>