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
                        <h3>Consultar Chamados</h3>

                        <h6>Consulte todos seus chamados e realize os atendimentos</h6>


                    </div>
                    <div class="card-body">
                        <form method="post" action="consultar_chamados.php">
                            <div class="form-group">

                                <label>Escolha a situação</label>
                                <select class="form-control" name="setor" id="setor">
                                    <option value="" disabled selected>Todos</option>
                                    <option value="setora">Setor A</option>
                                    <option value="setorb">Setor B</option>
                                    <option value="setorc">Setor C</option>

                                </select>

                            </div>

                            <button class="btn-btn-botaoazul" name="btn_gravar">Pesquisar</button>

                        </form>

                    </div>
                    <hr>
                    <div class="card-body">

                        <div class="card">
                            <div class="card-header bg-light"><!-- Adiciona um tom de cinza claro -->

                                <h6 class="card-title">Resultado encontrado</h6>


                            </div>
                            <div class="card-body"> <!-- Organiza a tabela adicionando um espaço do título da tabela e o seu conteúdo -->
                                <div class="row"> <!-- Ainda não sei -->
                                    <div class="col-12"> <!-- Largura da tabela -->
                                        <div class="card"> <!-- Contornos da tabela? -->


                                            <div class="card-body table-responsive p-0">
                                                <table class="table table-hover table-bordered table-striped"> <!-- Configura a tabela, altera as cores das linhas (Cinza e outra Branca) e configura para escurecer mais quando passar o mouse em cima da linha-->
                                                    <thead>
                                                        <tr>
                                                            <th>Data Abertura</th>
                                                            <th>Funcionário</th>
                                                            <th>Equipamento</th>
                                                            <th>Problema</th>
                                                            <th>Data Atendimento</th>
                                                            <th>Técnico</th>
                                                            <th>Data Encerramento</th>
                                                            <th>Laudo</th>
                                                            <th>Ação</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>{Abertura}</td>
                                                            <td>{Funcionário}</td>
                                                            <td>{Equipamento}</td>
                                                            <td>{Problema}</td>
                                                            <td>{Atendimento}</td>
                                                            <td>{Técnico}</td>
                                                            <td>{Encerramento}</td>
                                                            <td>{Laudo}</td>
                                                            <td>
                                                                <a href="#" class="btn-btn-botaoazul btn-xs">Ver mais</a>
                                                                <a href="#" class="btn btn-warning btn-xs">Atender</a>
                                                                <a href="#" >Finalizar</a>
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