<?php
include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Src\Public\Util;

Util::VerificarLogado();

?>

<nav class="main-header navbar navbar-expand navbar-white navbar-light">

  <!-- ESQUERDA: Botão dos 3 risquinhos -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#">
        <i class="fas fa-bars"></i>
      </a>
    </li>
  </ul>

  <!-- Left navbar links -->
  <ul class="navbar-nav" style="position:absolute; top:10px; right:10px;">
    <li class="nav-item">
      <a href="../../Template/_includes/pdf/manualadm.pdf" class="nav-link" target="_blank" download="Manual_Administrador_<?php echo date('Ymd_His'); ?>.pdf">Dúvidas? Baixe o manual do Administrador</a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <!-- Messages Dropdown Menu -->
    <li class="nav-item dropdown">
      <a class="nav-link" data-toggle="dropdown" href="#">

      </a>
      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <a href="#" class="dropdown-item">
          <!-- Message Start -->
          <div class="media">
            <img src="../../dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
            <div class="media-body">

            </div>
          </div>
          <!-- Message End -->
        </a>
        <div class="dropdown-divider"></div>
        <a href="#" class="dropdown-item">
          <!-- Message Start -->
          <div class="media">
            <img src="../../dist/img/user8-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
            <div class="media-body">

            </div>
          </div>
          <!-- Message End -->
        </a>
        <div class="dropdown-divider"></div>
        <a href="#" class="dropdown-item">
          <!-- Message Start -->
          <div class="media">
            <img src="../../dist/img/user3-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
            <div class="media-body">

              <p class="text-sm"></p>
              <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i></p>
            </div>
          </div>
          <!-- Message End -->
        </a>
        <div class="dropdown-divider"></div>

      </div>
    </li>
    <!-- Notifications Dropdown Menu -->
    <li class="nav-item dropdown">

    </li>
    <li class="nav-item">

    </li>
  </ul>
</nav>
<div class="loader loader-default" data-text="Carregando..." data-blink></div>