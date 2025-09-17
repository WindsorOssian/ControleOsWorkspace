<?php

namespace Src\Resource\api\Classes; // Para usar composer 1 - Coloque o namespace para ser reconhecido e usado por fora

class ApiRequest
{

    // Por segurança iremos restringir só para POST(verbo)

    private $method_avaliable = ['POST']; // Se fosse adicionar mais fariamos ['POST', 'DELETE', 'PUT', ...'], 
    private $data;

    // Criamos array no construct
    public function __construct()
    {
        $this->data = []; // ou $this->data = array();
    }

    // O GET e SET do METHOD que o cliente está mandando para ver se está de acordo com a nossa restrição de POST
    public function SetMethod($m) // Setar/Guardar
    {
        $this->data['method'] = $m;
    }
    public function GetMethod() // Recuperar
    {
        return $this->data['method'];
    }

    // o GET e SET do ENDPOINT
    public function SetEndPoint($p)
    {
        $this->data['endpoint'] = $p;
    }
    public function GetEndPoint()
    {
        return $this->data['endpoint'];
    }

    // Vamos verificar se o Verbo permitido existe no array definido
    public function CheckMethod()
    {
        // Um teste e ele irá retornar bool
        // Está em array, Quem? $this->GetMethod(), Qual array? $this->method_avaliable
        return in_array($this->GetMethod(), $this->method_avaliable);
        // return in_array($method, $this->method_avaliable);
    }

    // Função que envia o Response (Tchau meu filho vai)
    public function SendResponse()
    {
        header('Content-Type: application/json'); // Cabeçalho
        echo json_encode($this->data); // Envia para quem solicitou
        exit; // Encerra
    }

    // Cria a função que criara o array para ser enviado para o RESPONSE
    public function SendData($msg = '', $result, $status)
    {
        $this->data = [
            'status' => $status,
            'message' => $msg,
            'result' => $result
        ];

        $this->SendResponse();
    }

}
