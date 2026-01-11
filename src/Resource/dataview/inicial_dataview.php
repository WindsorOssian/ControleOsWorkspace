<?php

include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Src\Public\Util;

Util::VerificarLogado();

use Src\Controller\ChamadoCTRL;

$dados = (new ChamadoCTRL)->MostrarDadosChamadoCTRL();