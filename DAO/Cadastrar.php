<?php
    namespace Projeto\ti23t\DAO;
    require_once('Conexao.php');
    use Projeto\ti23t\DAO\Conexao;

    Class Cadastrar{

        public function cadastrarCliente(Conexao $conexao,
                                         string $nome,
                                         string $telefone,
                                         string $endereco,
                                         string $dtNascimento)
        {
            try{
                $conn   = $conexao->conectar();//Abre a conexão com o banco
                $sql    = "Insert into clienteTI23T(codigo, nome, telefone, endereco, dataDeNascimento)
                           values('','$nome','$telefone', '$endereco', '$dtNascimento')";
                $result = mysqli_query($conn, $sql);//Executando o comando criado
                //Fechar o mysql
                mysqli_close($conn);
                //Verifico se inseriu ou não o dado
                if($result){
                    return "<br><br> Inserido com sucesso!";
                }
                return "<br><br>Não inserido!";
            }catch(Exception $erro){
                return "<br><br>Impossível cadastrar cliente!!! <br><br> $erro";
            }//fim do catch
        }//fim do cadastrarCliente
    }//fim da classe
?>