<?php
include_once dirname(__DIR__, 3) . '/vendor/autoload.php';
use Src\Public\Util;

Util::VerificarLogado();
?>
<!DOCTYPE html>
<html>

<head>
    <?php
    include_once PATH . 'Template/_includes/_head.php';
    include_once PATH . 'template/_includes/_scripts.php';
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
                        <h3>Mudar senha</h3>

                        <h6>Altere sua senha aqui</h6>


                    </div>
                    <div class="card-body">
                        <form method="post" id="formSenhaAtual">
                            <!-- <div class="form-group"> -->
                            <label>Senha atual</label>

                            <div class="password-wrapper">

                                <input maxlength="12" type="password" name="senha" id="senha" class="form-control obg" placeholder="Digite aqui...">
                                <span class="toggle-eye" data-toggle-password="senha"> <i class="fa fa-eye"></i> </span>


                            </div>

                            <br>
                            <button type="button" class="btn btn-success" onclick="VerificarSenhaAtual('formSenhaAtual', 'formNovaSenha')">Verificar senha atual</button>
                        </form>

                        <form id="formNovaSenha" class="d-none">
                            <label>Nova senha</label>
                            <div class="password-wrapper">

                                <input maxlength="12" type="password" name="nova_senha" id="nova_senha" class="form-control obg" placeholder="Digite aqui...">
                                <span class="toggle-eye" data-toggle-password="nova_senha"> <i class="fa fa-eye"></i> </span>
                            </div>
                            <br>
                            <!-- <div class="senha-requisitos">
                                <p><span id="length" class="invalid">• Mínimo 6 caracteres</span></p>
                                <p><span id="lowercase" class="invalid">• Letra minúscula</span></p>
                                <p><span id="uppercase" class="invalid">• Letra maiúscula</span></p>
                                <p><span id="number" class="invalid">• Número</span></p>
                                <p><span id="special" class="invalid">• Caractere especial</span></p>
                            </div> -->
                            <!-- <br> -->
                            <label>Repetir senha</label>
                            <div class="password-wrapper">

                                <input maxlength="12" type="password" name="repetir_senha" id="repetir_senha" class="form-control obg" placeholder="Digite aqui...">
                                <span class="toggle-eye" data-toggle-password="repetir_senha"> <i class="fa fa-eye"></i> </span>
                                <!-- </div> -->
                            </div>

                            <br>
                            <button type="button" class="btn btn-success" onclick="MudarSenha('formNovaSenha', 'formSenhaAtual')">Gravar</button>


                            <!-- <ul id="password-requirements">
                                <li id="length" class="invalid">Mínimo 6 caracteres</li>
                                <li id="lowercase" class="invalid">Letra minúscula</li>
                                <li id="uppercase" class="invalid">Letra maiúscula</li>
                                <li id="number" class="invalid">Número</li>
                                <li id="special" class="invalid">Caractere especial</li>
                            </ul> -->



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
    // include_once PATH . 'Template/_includes/_msg.php';
    ?>
    <script>
        ativarEnterParaProximoCampo(); // Pode passar seletor personalizado se quiser
        ativarToggleSenha();
        // ativarRequisitosSenha('nova_senha');
    </script>
    <script src="../../Resource/ajax/usuario_ajax.js"></script>
</body>

</html>