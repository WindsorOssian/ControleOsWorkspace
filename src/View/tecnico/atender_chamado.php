<?php
include_once dirname(__DIR__, 3) . '/vendor/autoload.php';
?>
<!DOCTYPE html>
<html>

<head>
    <?php
    include_once PATH . 'Template/_includes/_head.php';
    ?>
    <!-- <link rel="stylesheet" href="../../Template/dist/css/controleos.css"> -->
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
                        <h3>Atender Chamado</h3>

                        <h6>Faça os atendimentos aqui</h6>


                    </div>
                    <div class="card-body">
                        <form method="post" action="atender_chamado.php">

                            <!-- Primeira linha (exemplo com 2 campos lado a lado) -->
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="nome">Data</label>
                                        <input type="text" name="nome" id="nome" class="form-control bg-light"  placeholder="Digite aqui...">
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="email">Funcionário</label>
                                        <input type="text" name="email" id="email" class="form-control bg-light"  placeholder="Digite aqui...">
                                    </div>
                                </div>
                            </div>

                            <!-- Segunda linha (exemplo com 2 campos lado a lado) -->
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="telefone">Setor</label>
                                        <input type="text" name="telefone" id="telefone" class="form-control bg-light"  placeholder="Digite aqui...">
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="telefone">Equipamento</label>
                                        <input type="text" name="telefone" id="telefone" class="form-control bg-light"  placeholder="Digite aqui...">
                                    </div>
                                </div>

                            </div>

                            <div>
                                <div class="form-group">
                                    <label for="endereco">Descrição do problema</label>
                                    <!-- Caso queira um campo maior (textarea) para endereço -->
                                    <textarea name="endereco" id="endereco" class="form-control bg-light" rows="3" placeholder="Digite aqui..."></textarea>
                                </div>
                            </div>

                            <div>
                                <div class="form-group">
                                    <label for="endereco">Laudo</label>
                                    <!-- Caso queira um campo maior (textarea) para endereço -->
                                    <textarea name="endereco" id="endereco" class="form-control" rows="3" placeholder="Digite aqui..."></textarea>
                                </div>
                            </div>
                            <button class="btn btn-success" name="btn_gravar">Finalizar</button>
                            <br>
                        </form>
                    </div>

                </div>

        </div>


        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <footer class="main-footer">
        <div class="float-right d-none d-sm-block">
            <b>Version</b> 3.0.1
        </div>
        <strong>Copyright &copy; 2014-2019 <a href="http://adminlte.io">AdminLTE.io</a>.</strong> All rights
        reserved.
    </footer>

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
</body>

</html>