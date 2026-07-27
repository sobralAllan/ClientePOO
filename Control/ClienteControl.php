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

        public function atualizarNome(int $codigo, string $nome):string
        {
            if($this->cliente->codigo == $codigo){
                $this->cliente->nome = $nome;
                return "Nome atualizado com sucesso!";
            }else{
                return "Nome não atualizado!";
            }
        }//fim do atualizarNome

        public function atualizarEndereco(int $codigo, string $endereco):string
        {
            if($this->cliente->codigo == $codigo){
                $this->cliente->endereco = $endereco;
                return "Endereço atualizado com sucesso!";
            }else{
                return "Endereço não atualizado!";
            }
        }//fim do atualizarEndereço

        
        public function atualizarTelefone(int $codigo, string $telefone):string
        {
            if($this->cliente->codigo == $codigo){
                $this->cliente->telefone = $telefone;
                return "Telefone atualizado com sucesso!";
            }else{
                return "Telefone não atualizado!";
            }
        }//fim do atualizarTelefone

        public function atualizarData(int $codigo, string $data):string
        {
            if($this->cliente->codigo == $codigo){
                $this->cliente->dataDeNascimento = $data;
                return "Data de Nascimento atualizado com sucesso!";
            }else{
                return "Data de Nascimento não atualizado!";
            }
        }//fim do atualizarDataDeNascimento

        public function excluir(int $codigo):string
        {
            if($this->cliente->codigo == $codigo){
                $this->cliente->codigo           = 0;
                $this->cliente->nome             = "";
                $this->cliente->telefone         = "";
                $this->cliente->endereco         = "";
                $this->cliente->dataDeNascimento = "";
                return "Cliente $codigo excluído com sucesso!";
            }else{
                return "Cliente $codigo não encontrado!";
            }
        }//fim do excluir
    }//fim da classe Control
?>