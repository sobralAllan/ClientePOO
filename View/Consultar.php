<?php
    namespace Projeto\ti23t\View;
    require_once('../Model/Cliente.php');
    require_once('../Control/ClienteControl.php');
    require_once('../DAO/Consultar.php');
    require_once('../DAO/Conexao.php');
    use Projeto\ti23t\Model\Cliente;
    use Projeto\ti23t\Control\Control;
    use Projeto\ti23t\DAO\Consultar;
    use Projeto\ti23t\DAO\Conexao;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $resultado = "";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Cliente</title>
</head>
<body>
    <h1>Consultar Cliente</h1>
    <form method="POST">
        <label>Código: </label>
        <input type="number" name="codigo" id="codigo"/>
        <button type="submit">Consultar
        <?php
            //Chamando o método de consulta, para mostrar todos os dados do cliente cadastrado
            $resultado = $consultar->consultarCliente($conexao, $_POST['codigo']);
        ?>
        </button>
    </form>
    <br><br>
    <?php echo $resultado; ?>
    <a href="../index.php"><button>Voltar</button></a>
</body>
</html>