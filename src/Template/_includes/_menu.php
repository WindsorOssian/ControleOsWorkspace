<?php
include_once dirname(__DIR__, 3) . '/vendor/autoload.php';
// Para reconhecer o use precisa disso: autoload
use Src\Public\Util; // Sem o composer usaria o require_once ou include_once

if(isset($_GET['close']) && $_GET['close'] == 1){
  Util::Deslogar();
}

?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="../../index3.html" class="brand-link">
    <img src="../../dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">AdminLTE 3</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="../../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">Alexander Pierce</a>
      </div>
    </div>

    <!-- Equipamento -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
              Equipamento
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../../View/adm/equipamento.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Novo</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/alocar_equipamento.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Alocar</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/consultar_equipamento.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Consultar</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/gerenciar_tipoequipamento.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Tipos</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/gerenciar_modelosequipamento.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Modelos</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/gerenciar_setor.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Gerenciar Setores</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/remover_equipamento.php" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Remover</p>
              </a>
            </li>
          </ul>
        </li>


        <!-- Usuário -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                  Usuário
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="../../View/adm/novo_usuario.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Novo Usuário</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="../../View/adm/consultar_usuario.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Consultar Usuário</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Remover Usuário</p>
                  </a>
                </li>

              </ul>
            </li>
          </ul>
        </nav>

        <!-- Funcionário -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                  Funcionário
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <!-- <li class="nav-item"> -->
                <!-- <a href="../../View/funcionario/gerenciar_setor.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Cadastrar Setor</p>
                  </a> -->
                <!-- </li> -->
                <li class="nav-item">
                  <a href="../../View/funcionario/novo_chamado.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Novo Chamado</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="../../View/funcionario/meus_chamados.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Meus Chamados</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="../../View/funcionario/meus_dados.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Meus Dados</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="../../View/funcionario/mudar_senha.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Mudar Senha</p>
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        </nav>

        <!-- Técnico -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-item has-treeview">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                  Técnico
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="../../View/tecnico/atender_chamado.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Atender Chamado</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="../../View/tecnico/consultar_chamados.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Consultar Chamados</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="../../View/tecnico/tec_alterar_senha.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Mudar senha</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="../../View/tecnico/tec_meus_dados.php" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Meus Dados</p>
                  </a>
                </li>
              </ul>
            </li>
            <li class="nav-item">
              <a href="../../Template/_includes/_menu.php?close=1" class="nav-link">
                <i class="fas fa-sign-out-alt fa-spin nav-icon"></i>
                <p>SAIR</p>
              </a>
            </li>
          </ul>
        </nav>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>