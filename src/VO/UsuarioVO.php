<?php

namespace Src\VO; // Src é o que definimos no composer e VO é aonde esse arquivo está.
// Pode ser usado em outras classe porque carimbou o namespace dele
use Src\Public\Util;
use Src\VO\EnderecoVO;

class UsuarioVO extends EnderecoVO{ // Encapsulamento a casca é a função get / set podemos tratar informações antes delas serem setadas, tipo verificar se de fato é um número ali a ser inserido. Tipo aquelas validações que fiz em outro projeto aonde na regra de negocio queria um numero e nao podia digitar letras

        //Parâmetros, estão privativos a essa classe UsuarioVO
        
        private $id; // Modificador de acesso
        private $tipo; // Tecnica do qual você da acesso ao recurso
        private $nome;
        private $email;
        private $cpf;
        private $tel;
        private $senha;
        private $status;
        
        //Get e Set Id
        public function setId(int $p_id) : void
        { // Aqui setta o valor
            $this->id = $p_id; // Essa linha faz com que o valor do parâmetro ($p_id) seja armazenado na propriedade (id)
        }
        public function getId() : int // segurança a mais tipando o que precisa ser retornado
        { // Resgata o valor que já está armazenado da própriedade Id, não possui parâmetros
            return $this->id; // Retorna o valor que foi armazenado no id pela função anterior 
        }
        //Get e Set Tipo
        public function setTipo(int $p_tipo) : void //Sempre que você declarar uma propriedade no private com $, ao acessá-la dentro da classe usando $this->, deve usar exatamente o mesmo nome, mas sem o $.
        {
            $this->tipo = $p_tipo;
        }
        public function getTipo() : int
        {
            return $this->tipo;
        }
        //Get e Set Nome
        public function setNome(string $p_nome) : void
        {
            $this->nome = Util::TratarDadosGeral($p_nome);
        }
        public function getNome() : string
        {
            return $this->nome;
        }
        //Get e Set Email
        public function setEmail(string $p_email) : void // Set sempre é void
        {
            $this->email = Util::RemoverTags($p_email);
        }
        public function getEmail() : string
        {
            return $this->email;
        }
        //Get e Set Cpf
        public function setCpf(string $p_cpf) : void // Set sempre é void
        {
            $this->cpf = Util::TirarCaracteresEspeciais($p_cpf);
        }
        public function getCpf() : string
        {
            return $this->cpf;
        }
        //Get e Set Tel
        public function setTelefone(string $p_tel) : void // Set sempre é void
        {
            $this->tel = Util::TirarCaracteresEspeciais($p_tel);
        }
        public function getTelefone() : string
        {
            return $this->tel;
        }
        //Get e Set Senha
        public function setSenha(string $p_senha) : void // Set sempre é void
        {
            $this->senha = Util::RemoverTags($p_senha);
        }
        public function getSenha() : string
        {
            return $this->senha;
        }
        //Get e Set Status
        public function setStatus(int $p_status) : void // Set sempre é void
        {
            $this->status = $p_status;
        }
        public function getStatus() : int
        {
            return $this->status;
        }


}