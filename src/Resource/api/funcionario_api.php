<?php

include_once dirname(__DIR__,3) . '/vendor/autoload.php'; // Para composer 4

use Src\Resource\api\Classes\FuncionarioEndPoints; // Serve para podermos usar FuncionarioEndPoints

// Objeto dela
$obj = new FuncionarioEndPoints();

// Para ver o tipo de envio e impedir outro tipo indesejado
// Setou o método enviado
$obj->SetMethod($_SERVER['REQUEST_METHOD']);

// Verifica se o verbo é válido, se for invalido finaliza aqui
if (!$obj->CheckMethod())
    $obj->SendData('METHOD INVÁLIDO', "-1", "ERRO");

// Recupera todo o conteúdo enviado
$recebido = getallheaders();

// Verifica se o pacote recebido é JSON com TRUE ou FALSE
$json = $recebido['Content-Type'] == 'application/json' ? true : false;

// Verifica se o pacote de dados do CLIENTE é no formato JSON
if ($json) {
    $dados = file_get_contents('php://input'); // Recupera o pacote inteiro(forma bruta) do array JSON e guarda em $dados
    // Realiza a conversão para deixar o pacote em array
    $dados = json_decode($dados, true); // Sem o true ele virá só um objeto
} else {
    $dados = $_POST;
}

// Seta o EndPoint que o cliente quer acessar
$obj->SetEndPoint($dados['endpoint']);

// Faz a checagem se o ENDPOINT existe, se não existir encerra 
if(!$obj->CheckEndPoint($obj->GetEndPoint()))
$obj->SendData('ENDPOINT INVÁLIDO', "-1", "ERRO");

// Passa os dados para a função do objeto
$obj->AddParametes($dados);

// Vai guardar o return
$result = $obj->{$obj->GetEndPoint()}(); // Vai possuir o nome da função dinamicamente exemplo: $obj->GetEndPoint() ao invés de somar

// Vai meu filho
$obj->SendData("Resultado", $result, 'SUCESSO');
