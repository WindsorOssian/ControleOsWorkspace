<?php
include_once dirname(__DIR__, 3) . '/vendor/autoload.php';
// Para reconhecer o use precisa disso: autoload
use Src\Public\Util; // Sem o composer usaria o require_once ou include_once

if (isset($_GET['close']) && $_GET['close'] == 1) {
  Util::Deslogar();
}

?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="inicial_adm.php" class="brand-link">
    <img src="../../Template/dist/img/adminchapeu.png"
      alt="User Image"
      class="brand-image img-circle elevation-3"
      style="opacity:.9">
    <span class="brand-text font-weight-light">Administrador</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="../../Template/dist/img/avatar5.png" alt="User Imagem" class="img-circle elevation-2">
      </div>
      <div class="info">
        <a href="inicial_adm.php" class="d-block"><?= Util::NomeLogado(); ?></a> <!-- Funciona sem o id="nome" -->
      </div>
    </div>

    <!-- Equipamento -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-tools"></i>
            <p>
              Equipamento
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../../View/adm/equipamento.php" class="nav-link">
                <i class="fas fa-wrench nav-icon"></i>
                <p>Novo</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/alocar_equipamento.php" class="nav-link">
                <i class="fas fa-archive nav-icon"></i>
                <p>Alocar</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/consultar_equipamento.php" class="nav-link">
                <i class="fas fa-search-plus nav-icon"></i>
                <p>Consultar</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/gerenciar_tipoequipamento.php" class="nav-link">
                <i class="fas fa-tv nav-icon"></i>
                <p>Tipos</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/gerenciar_modelosequipamento.php" class="nav-link">
                <i class="fas fa-tags nav-icon"></i>
                <p>Modelos</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/gerenciar_setor.php" class="nav-link">
                <i class="fas fa-th-list nav-icon"></i>
                <p>Gerenciar Setores</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/remover_equipamento.php" class="nav-link">
                <i class="fas fa-trash-alt nav-icon"></i>
                <p>Remover</p>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
    <!-- Usuário -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-user"></i>
            <p>
              Usuário
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="../../View/adm/novo_usuario.php" class="nav-link">
                <i class="fas fa-user-plus nav-icon"></i>
                <p>Novo Usuário</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/consultar_usuario.php" class="nav-link">
                <i class="fas fa-search nav-icon"></i>
                <p>Consultar Usuário</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../View/adm/mudar_senha.php" class="nav-link">
                <i class="far fa-edit nav-icon"></i>
                <p>Mudar senha</p>
              </a>
            </li>
            <!-- <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="fas fa-user-times"></i>
                <p>Remover Usuário</p>
              </a>
            </li> -->
          </ul>
        </li>
      </ul>
    </nav>

    <!-- SAIR -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="../../Template/_includes/_menu.php?close=1" class="nav-link">
            <i class="fas fa-sign-out-alt fa-spin nav-icon"></i>
            <p>Sair</p>
          </a>
        </li>
      </ul>



      <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>