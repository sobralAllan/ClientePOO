<?php
    namespace Projeto\ti23t\View;
    require_once('../Model/Cliente.php');
    require_once('../Control/ClienteControl.php');
    use Projeto\ti23t\Model\Cliente;
    use Projeto\ti23t\Control\Control;
    //Iniciar a sessão
    session_start();
    $clienteRecuperado = $_SESSION["cliente"];
    $controle = new Control($clienteRecuperado);//Para acessar os métodos de atualização
    $resultado = 0;//Instanciar ou Setar o valor inicial
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Cliente</title>
</head>
<body>
    <h1>Excluir Cliente</h1>
    <?php echo "Deseja excluir o cliente: ".$clienteRecuperado->codigo."?"?>
    <form method="POST">
        <button type="submit">Excluir
            <?php
                
                $resultado = $controle->excluir();   
            ?>
        </button>   
    </form>
    <?php
        if($resultado == 1){
            echo "Excluído com sucesso!";
        }else{
            echo "Aperte o botão para confirmar a exclusão!";
        }
    ?>
    <a href="../index.php"><button>Voltar</button></a>
</body>
</html>