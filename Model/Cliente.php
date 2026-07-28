<?php
   namespace Projeto\ti23t\Model;
   
   class Cliente{
        //Encapsulamento: Definir as variáveis como private
        private int      $codigo;
        private string   $nome;
        private string   $telefone;
        private string   $endereco;
        private string   $dataDeNascimento;

        //Primeira Coisa: Criar um Construtor
        public function __construct(int $codigo, string $nome, string $telefone, 
                                   string $endereco, string $dataDeNascimento)
        {
            $this->codigo           = $codigo;
            $this->nome             = $nome;
            $this->telefone         = $telefone;
            $this->endereco         = $endereco;
            $this->dataDeNascimento = $dataDeNascimento;
        }//fim do construtor ->CADASTRAR

        //Métodos GETs e SETs
        public function __get(string $dados):mixed
        {
            return $this->$dados;
        }//fim do get

        public function __set(string $variavel, string $novoDado):void
        {
            $this->$variavel = $novoDado;
        }//fim set
   }//fim da classe
?>