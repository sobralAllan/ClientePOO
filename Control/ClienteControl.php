<?php
    namespace Projeto\ti23t\Control;//Conectar os arquivos
    require_once('../Model/Cliente.php');//Acessar o conteúdo do arquivo
    use Projeto\ti23t\Model\Cliente;//Acessar e indicar a classe e seus métodos

    class Control{
        private Cliente $cliente;

        public function __construct(Cliente $cliente)
        {
            $this->cliente = $cliente;//Cadastrar Cliente
        }//fim do construtor

        //Consultar
        public function consultarCliente():string
        {
            return "<br>Código: "            .$this->cliente->codigo    .
                   "<br>Nome: "              .$this->cliente->nome      .
                   "<br>Telefone: "          .$this->cliente->telefone  .
                   "<br>Endereço: "          .$this->cliente->endereco  .
                   "<br>Data de Nascimento: ".$this->cliente->dataDeNascimento;
        }//fim do método

        public function atualizarNome(string $nome):string
        {
            $this->cliente->nome = $nome;
            return "$nome, atualizado com sucesso!";
        }//fim do atualizarNome

        public function atualizarEndereco(string $endereco):string
        {
            $this->cliente->endereco = $endereco;
            return "$endereco, atualizado com sucesso!";
        }//fim do atualizarEndereço

        
        public function atualizarTelefone(string $telefone):string
        {
            $this->cliente->telefone = $telefone;
            return "$telefone, atualizado com sucesso!";
        }//fim do atualizarTelefone

        public function atualizarData(string $data):string
        {
            $this->cliente->dataDeNascimento = $data;
            return "Data de Nascimento atualizado com sucesso!";
        }//fim do atualizarDataDeNascimento

        public function excluir():int
        {
            $cod = $this->cliente->codigo;
            $this->cliente->codigo           = 0;
            $this->cliente->nome             = "";
            $this->cliente->telefone         = "";
            $this->cliente->endereco         = "";
            $this->cliente->dataDeNascimento = "";
            return 1;
        }//fim do excluir
    }//fim da classe Control
?>