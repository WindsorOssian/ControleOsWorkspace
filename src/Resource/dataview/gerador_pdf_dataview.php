<?php 

include_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Src\Public\Util;

Util::VerificarLogado();

// Veio da biblioteca Dompdf o README.md
// reference the Dompdf namespace
use Dompdf\Dompdf;

// instantiate and use the dompdf class
$dompdf = new Dompdf();
