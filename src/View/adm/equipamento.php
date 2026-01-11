<?php
include_once dirname(__DIR__, 2) . '/Resource/dataview/equipamento_dataview.php';

// Detecta se é edição ou cadastro
$isEdit = isset($equipamento); // boolean flag

// Título para o <h3>
$titulo = $isEdit ? 'Alterar' : 'Novo'; // Usamos essa flag depois no operador ternário para decidir qual texto exibir

// Verbo para a frase no <h6>
$verbo = $isEdit ? 'alterar' : 'cadastrar';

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
                        <h3><?= $titulo ?> Equipamento</h3>

                        <h6>Aqui você poderá <?= $verbo ?> seus equipamentos</h6>


                    </div>
                    <div class="card-body">
                        <form id="formCad" method="post" action="equipamento.php">
                            <input type="hidden" id="tipo_id" value="<?= isset($equipamento) ? $equipamento['tipo_id'] : '' ?>">
                            <input type="hidden" id="modelo_id" value="<?= isset($equipamento) ? $equipamento['modelo_id'] : '' ?>"> <!-- O nome entre os '' precisa ser igual ao do banco de dados -->
                            <input type="hidden" id="id_equipamento" value="<?= isset($equipamento) ? $equipamento['id'] : '' ?>"> <!-- Deixe o id igual no data view respectivo, no caso foi o alterar -->

                            <div class="form-group">

                                <label>Tipo</label>
                                <select class="form-control obg" name="tipo" id="tipo">
                                    <!-- <option value="">Selecione</option>Inicialmente -->

                                </select>
                                <br>

                                <label>Modelo</label>
                                <select class="form-control obg" name="modelo" id="modelo">


                                </select>
                                <br>

                                <label>Identificação</label>
                                <input maxlength="20" type="text" name="identificacao" id="identificacao" class="form-control obg" placeholder="Digite aqui..." value="<?= isset($equipamento) ? $equipamento['identificacao'] : '' ?>">
                                <br>

                                <label for="descricao">Descrição</label>
                                <textarea maxlength="100" id="descricao" name="descricao" rows="4" class="form-control obg" placeholder="Digite aqui..."><?= isset($equipamento) ? $equipamento['descricao'] : '' ?></textarea>
                                <!-- <small id="contadorDescricao" class="form-text text-muted">Restam 100 caracteres.</small> -->
                            </div>

                            <button type="button" onclick=" GravarEquipamento('formCad')" class="btn btn-success" name="btn_gravar"><?= $titulo ?></button>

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
        ContadordeArea();
        ativarEnterParaProximoCampo();
    </script>

</body>

</html>