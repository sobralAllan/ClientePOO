<?php
    namespace Projeto\ti23t\DAO;
    require_once('Conexao.php');
    use Projeto\ti23t\DAO\Conexao;

    Class Atualizar{
        function atualizarCliente(Conexao $conexao, 
                                  int $codigo, 
                                  string $campo, 
                                  string $dado)
        {
            try{
                $conn   = $conexao->conectar();//Abrir a conexao
                $sql    = "update clienteTI23T set $campo = '$dado' where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                //Fechar o comando
                mysqli_close($conn);
                //Avisa o usuário se atualizou ou não
                if($result){
                    return "<br><br>Atualizado com sucesso!";
                }
                return "<br><br>Não atualizado!";
            }catch(Exception $erro){
                echo $erro;
            }
        }//fim do atualizarCliente
    }//fim do método
?>