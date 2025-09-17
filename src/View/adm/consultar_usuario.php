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

<body class="hold-transition sidebar-mini sidebar-collapse"> <!-- Faz com que o menu se abra ao passar o mouse, garantindo uma transição suave. -->
    <!-- Site wrapper -->
    <div class="wrapper">

        <?php
        include_once PATH . 'Template/_includes/_topo.php';
        include_once PATH . 'Template/_Includes/_menu.php';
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
                        <h3>Consultar Usuário</h3>

                        <h6>Aqui você consulta todos os seus usuários</h6>


                    </div>
                    <div class="card-body"> <!-- Essa tag organiza melhor o conteúdo da página -->
                        <form method="post" action="consultar_usuario.php">
                            <div class="form-group"> <!-- Separa o input do botão, adiciona um espaço entre eles -->

                                <label>Pesquisar usuário</label>
                                <input onkeyup="FiltrarUsuario()" type="text" class="form-control" value="<?= isset($_GET['filtro']) ? $_GET['filtro'] : '' ?>" placeholder="Digite pelo menos 3 caracteres para pesquisar..." name="nome_filtro" id="nome_filtro" maxlength="3">

                            </div>

                            <!-- <button class="btn-btn-botaoazul" name="btn_buscar">Buscar</button> -->

                        </form>

                    </div>
                    <hr>
                    <div class="card-body" id="divResult" style="display: none;">
                        <!-- Esse div é o div da tabela, no caso colocamos um id e um estilo none, para que no ajax ela só apareça quando der certo e fique escondido quando não achar algo, no ajax fizemos modificações também -->

                        <div class="card">
                            <div class="card-header bg-light"> <!-- Adiciona um tom de cinza claro -->

                                <h6 class="card-title">Usuários cadastrados</h6>

                            </div>

                            <div class="card-body"> <!-- Organiza a tabela adicionando um espaço do título da tabela e o seu conteúdo -->
                                <div class="row"> <!-- Ainda não sei -->
                                    <div class="col-12"> <!-- Largura da tabela -->
                                        <div class="card"> <!-- Contornos da tabela? -->

                                            <div class="card-body table-responsive p-0">
                                                <table class="table table-hover table-bordered table-striped" id="tableResult"><!-- Configura a tabela -->
                                                    <!-- Então após o SWITCH CASE da Util.php e configurar a tabela do usuario_dataview.php, tiramos o conteúdo da tabela aqui. -->
                                                    <!-- Tudo será renderizado por causa do id="tableResult" com a utilização do JS -->




                                                </table>
                                            </div>
                                            <!-- /.card-body -->
                                        </div>
                                        <!-- /.card -->


                                    </div>

                                </div>
                                <!-- /.card -->
                            </div>
                        </div>
                    </div>
                </div>

            </section>
            <!-- /.content -->
        </div>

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
    <script src="../../Resource/ajax/usuario_ajax.js"></script>

    <?php
    if (isset($_GET['filtro'])) {
    ?>
        <script>
            FiltrarUsuario();
        </script>
    <?php } ?>
</body>

</html>