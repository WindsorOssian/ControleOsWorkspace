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
                        <h3>Alocar equipamento</h3>

                        <h6>Aqui você aloca um equipamento ao setor específico</h6>


                    </div>
                    <div class="card-body">
                        <form id="formCad" method="post" action="alocar_equipamento.php">
                            <div class="form-group">

                                <label>Setor</label>
                                <select class="form-control obg" name="setor" id="setor"> 
                                    <!-- Se essa linha com name e id existir no setor_dataview, não precisa colocar aqui na página alocar_equipamento.php  -->
                                    <!-- Se essa linha com name e id existir na página alocar_equipamento.php, não precisa colocar no setor_dataview  -->
                                </select>
                                
                                <br>

                                <label>Equipamento</label>
                                <select class="form-control obg" name="equipamento" id="equipamento">
                                
                                </select>
                                


                            </div>
                            <!-- Antigo botão e não funciona -->
                            <button type="button" onclick="AlocarEquipamento('formCad')" class="btn btn-success" name="btn_cadastrar">Alocar</button>
                            
                            <!-- <button onclick="return NotificarCamposAlocar('formCad')" class="btn btn-success" name="btn_cadastrar">Alocar</button>
                            <button onclick="return AlocarEquipamentos('formCad')" class="btn btn-success" name="btn_gravar">Alocar</button> -->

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
    <script src="../../Resource/ajax/setor_ajax.js"></script>
    <script src="../../Resource/ajax/equipamento_ajax.js"></script>
    <!-- Após o setor_ajax feito, coloque um script que irá vincular a dataview e o ajax com os dados do BC, geralmente colocamos algo para carregar aqui.-->
    <script>
        CarregarSetores();
        CarregarEquipamentosNaoAlocados();
        ativarEnterParaProximoCampo();
    </script>

</body>

</html>