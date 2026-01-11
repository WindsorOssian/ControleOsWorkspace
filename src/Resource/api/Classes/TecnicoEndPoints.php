<?php

namespace Src\Resource\api\Classes; // Para composer 3 - Para ser comsumido fora

use Src\Controller\ChamadoCTRL;
use Src\Controller\UsuarioCTRL; // Foi criado ao criar o $objCTRL = new UsuarioCTRL;
use Src\Public\Util;
use Src\Resource\api\Classes\ApiRequest; // Para usar composer 2 - Precisa já que vai herdar o Apiresquest
use Src\VO\ChamadoVO;
use Src\VO\TecnicoVO;
use Src\VO\UsuarioVO;

class TecnicoEndPoints extends ApiRequest
{ // Vai encorporar todos os recurso da ApiRequest através da herança

    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new UsuarioCTRL();
    }

    // Vai guardar todo o pacote de informação que o cliente passar
    private $params;

    // Recebe o que vier do Request
    public function AddParametes($p)
    {
        // Variavel array que vai guardar tudo que mandarem
        $this->params = $p;
    }

    // Verifica se existe o EndPoint dentro daquela Classe
    public function CheckEndPoint($endpoint)
    {   // Nessa classe tem esse endpoint?
        return method_exists($this, $endpoint);
    }

    public function DetalharUsuarioAPI()
    { // Define o método público DetalharUsuarioAPI, usado como endpoint da API para obter detalhes de um usuári

        // $objCTRL = new UsuarioCTRL; Instancia a classe de controle (Controller) responsável pela lógica de usuários
        if (Util::AuthenticationTokenAccess()) {
            $dados_usuario = $this->ctrl_user->DetalharUsuarioCTRL($this->params['id_user']);
            // Chama o método do controller passando o ID do usuário obtido da URL ou dos parâmetros da requisição
            // Ex: /api/usuario/5 → $this->params['id_user'] será 5
            // Esse método deve retornar os dados do usuário do banco ou outra fonte

            return $dados_usuario; // Retorna os dados obtidos (geralmente em formato de array ou objeto), que serão convertidos em JSON para a resposta da API
        } else
            return NAO_AUTORIZADO;
    }

    public function AlterarSenhaAPI()
    {
        if (Util::AuthenticationTokenAccess()) {
            $vo = new UsuarioVO();

            $vo->setId($this->params['cod_usuario']);

            $vo->setSenha($this->params['nova_senha']);

            return $this->ctrl_user->AlterarSenhaCTRL($vo, false);
        } else
            return NAO_AUTORIZADO;
    }

    public function VerificarSenhaAPI()
    {
        if (Util::AuthenticationTokenAccess()) {
            return $this->ctrl_user->VerificarSenhaCTRL($this->params['id_user'], $this->params['senha_digitada']);
        } else
            return NAO_AUTORIZADO;
    }
    // Agora vou para o ecmascript para consumir esse endpoint

    public function AlterarMeusDadosAPI(): int
    {
        if (Util::AuthenticationTokenAccess()) {
            $vo = new TecnicoVO;

            // Dados do técnico

            $vo->setNomeEmpresa($this->params['nome_empresa']);

            // Dados do Usuário pegamos da dataview
            $vo->setId($this->params['cod_usuario']);

            // Serão levados via params
            $vo->setTipo($this->params['tipo']);
            $vo->setNome($this->params['nome']);
            $vo->setEmail($this->params['email']);
            $vo->setCpf($this->params['cpf']);
            $vo->setTelefone($this->params['telefone']);

            // Dados do endereço
            $vo->setEnderecoId($this->params['cod_endereco']);
            $vo->setRua($this->params['rua']);
            $vo->setBairro($this->params['bairro']);
            $vo->setCEP($this->params['cep']);
            $vo->setCidade($this->params['cidade']);
            $vo->setEstado($this->params['estado']);

            return $this->ctrl_user->AlterarUsuarioCTRL($vo, false);

            // ou

            // $ret = $this->ctrl_user->AlterarUsuarioCTRL($vo, false);

            // return $ret;
        } else
            return NAO_AUTORIZADO;
    }

    public function FiltrarChamadoAPI()
    { // Criou o objeto na própria linha
        if (Util::AuthenticationTokenAccess()) {
            return (new ChamadoCTRL)->FiltrarChamadoCTRL($this->params['situacao']);
        } else
            return NAO_AUTORIZADO;
    }

    public function DetalharChamadoAPI(): array | bool
    { // Criou o objeto na própria linha
        if (Util::AuthenticationTokenAccess()) {
            return (new ChamadoCTRL)->DetalharChamadoCTRL($this->params['id']);
        } else
            return NAO_AUTORIZADO;
    }

    public function ValidarLoginAPI(): int | string
    {
        return $this->ctrl_user->ValidarLoginAPICtrl(
            $this->params['login'],
            $this->params['senha']
        );
    }

    public function AtenderChamadoAPI(): int
    { // Pegamos da ChamadoCTRL no AtenderChamadoCTRL
        if (Util::AuthenticationTokenAccess()) {
            $vo = new ChamadoVO;
            $vo->setIdTecnicoAtendimento($this->params['id_tec']);
            $vo->setIdChamado($this->params['id_chamado']);

            return (new ChamadoCTRL)->AtenderChamadoCTRL($vo);
        } else
            return NAO_AUTORIZADO;
    }

    public function FinalizarChamadoAPI(): int
    { // Pegamos da ChamadoCTRL no FinalizarChamadoCTRL 
        if (Util::AuthenticationTokenAccess()) {
            $vo = new ChamadoVO;
            $vo->setIdTecnicoEncerramento($this->params['id_tec']);
            $vo->setIdChamado($this->params['id_chamado']);
            $vo->setIdAlocar($this->params['id_alocar']);
            $vo->setLaudo($this->params['laudo']);
            return (new ChamadoCTRL)->FinalizarChamadoCTRL($vo);
        } else
            return NAO_AUTORIZADO;
    }
}
