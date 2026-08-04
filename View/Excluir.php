<?php
    namespace Projeto\ti23t\View;
    require_once('../Model/Cliente.php');
    require_once('../Control/ClienteControl.php');
    require_once('../DAO/Conexao.php');
    require_once('../DAO/Excluir.php');
    use Projeto\ti23t\Model\Cliente;
    use Projeto\ti23t\Control\Control;
    use Projeto\ti23t\DAO\Conexao;
    use Projeto\ti23t\DAO\Excluir;

    //Instanciar 
    $conexao   = new Conexao();
    $excluir   = new Excluir();
    $resultado = "";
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
    <form method="POST">
        <label>Código</label>
        <input type="number" name="codigo" id="codigo"/>
        <br><br>
        <button type="submit">Excluir
            <?php
                $resultado = $excluir->excluirCliente($conexao, $_POST['codigo']);
            ?>
        </button>   
    </form>
    <?php
        echo $resultado; 
    ?>
    <a href="../index.php"><button>Voltar</button></a>
</body>
</html>