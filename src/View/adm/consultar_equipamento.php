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
                        <h3>Consultar equipamento</h3>

                        <h6>Aqui você faz a consulta de todos seus equipamentos</h6>


                    </div>
                    <div class="card-body"> <!-- Essa tag organiza melhor o conteúdo da página -->
                        <form method="post" action="pdf_equipamento.php"><!-- Cria o formulário que envia os dados para a página pdf_equipamento.php, já que não mal usamos a action e tudo está sendo envia via POST -->
                        <input type="hidden" value="tela_excluir" id="tela">

                            <div class="form-group"> <!-- Separa o input do botão, adiciona um espaço entre eles -->

                                <div class="row"> <!-- Coloca um css na linha para poder separar as duas div abaixo-->

                                    <div class="form-group col-md-6"> <!-- O col-md-6  divide a tela, reservando o espaço para a esquerda -->

                                        <label>Tipo</label>
                                        <select class="form-control" name="tipo" id="tipo" onchange="FiltrarEquipamentos()"> <!-- onchange dispara um evento que chama um javascript -->
                                            <!-- this.value passa o id do item selecionado -->
                                        </select>
                                    </div>

                                    <br>

                                    <div class="form-group col-md-6">
                                        <label>Modelo</label>
                                        <select class="form-control" name="modelo" id="modelo" onchange="FiltrarEquipamentos()">

                                        </select>
                                    </div>

                                    <br>

                                </div>
                                <!-- <button class="btn-btn-botaoazul" name="btn_cadastrar">Buscar</button> Percebi que esse botão é inútil aqui-->
                                 
                            </div>
                            <center>
                                <button class="btn-btn-botaoazul" name="btn_pdf">Gerar PDF</button><!-- Se não colocar nada no type, o padrão é submit de qualquer forma baixa o PDF -->
                            </center>
                        </form>

                    </div>
                    <hr>
                    <div class="card-body">


                        <div class="card">
                            <div class="card-header bg-light"> <!-- Adiciona um tom de cinza claro -->

                                <h6 class="card-title">Equipamentos cadastrados</h6>

                            </div>
                            <div class="card-body"> <!-- Organiza a tabela adicionando um espaço do título da tabela e o seu conteúdo -->
                                <div class="row"> <!-- Ainda não sei -->
                                    <div class="col-12"> <!-- Largura da tabela -->
                                        <div class="card"> <!-- Contornos da tabela? -->
                                            <div class="card-body table-responsive p-0">
                                                <table class="table table-hover table-bordered table-striped" id="tableResult"><!-- Configura a tabela -->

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
                <form id="formAlt" method="post" action="consultar_equipamento.php">
                    <!-- /.content-wrapper -->

                    <?php include_once 'modais/excluir.php' ?>

                </form>
                <form id="formDesc" method="post" action="consultar_equipamento.php">

                    <?php include_once 'modais/descarte.php' ?>

                </form>
                <?php include_once 'modais/descarte_info.php' ?> <!-- Não precisa estar dentro do form, pois não tem botão de alterar nem nada do tipo -->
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

    <script src="../../Resource/ajax/equipamento_ajax.js"></script>
    <script>
        CarregarTipos();
        CarregarModelos();
        FiltrarEquipamentos();
        ativarEnterParaProximoCampo();
        BloquearDataFutura();
    </script>


</body>

</html>