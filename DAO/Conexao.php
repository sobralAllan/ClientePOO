<?php
    namespace Projeto\ti23t\DAO;

    class Conexao{
        function conectar(){
            try{
                //Acessar o banco de dados
                $conn = mysqli_connect('localhost',
                                       'root',
                                       '',
                                       'cliente');
                //Validação
                if($conn){
                    echo "<br>Conectado com sucesso!";
                    return $conn;
                }
                echo "Algo deu errado!";

            }catch(Exception $erro){
                echo "Algo deu errado<br><br> $erro";
            }
        }//fim do conectar
    }//fim da classe
?>