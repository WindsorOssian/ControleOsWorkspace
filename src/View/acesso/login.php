<?php

include_once dirname(__DIR__, 2) . '/Resource/dataview/usuario_dataview.php';
?>
<!DOCTYPE html>
<html>

<head>
    <?php
    include_once PATH . 'Template/_includes/_head.php';
    ?>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <h3>Controle Administrador</h3>
        </div>
        <!-- /.login-logo -->
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Faça seu login</p>

                <form id="formLOG" method="post">
                    <div class="input-group mb-3">
                        <input maxlength="12" id="login_usuario" name="login_usuario" class="form-control obg" placeholder="Digite seu CPF...">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input maxlength="12" id="senha_usuario" name="senha_usuario" type="password" class="form-control obg" placeholder="Sua senha...">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                 <span class="toggle-eye" data-toggle-password="senha_usuario"> <i class="fa fa-eye"></i> </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <!-- /.col -->
                        <div class="col-4">
                            <button type="submit" name="btn_logar" onclick="return NotificarCampos('formLOG')" class="btn btn-primary btn-block">Acessar</button>
                        </div>
                        <!-- /.col RETURN quando ele for falso ele para, quando ele for verdadeiro ele vai para o servidor chamar o dataview dele-->
                    </div>
                </form>


            </div>
            <!-- /.login-card-body -->
        </div>
    </div>
    <!-- /.login-box -->

    <?php
    include_once PATH . 'Template/_includes/_scripts.php';
    include_once PATH . 'Template/_includes/_msg.php';
    ?>

    <script src="../../Resource/ajax/usuario_ajax.js"></script>
    <script>
        ativarEnterParaProximoCampo();
        ativarToggleSenha();
    </script>
</body>

</html>