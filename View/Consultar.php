<?php
    namespace Projeto\ti23t\View;
    require_once('../Model/Cliente.php');
    require_once('../Control/ClienteControl.php');
    use Projeto\ti23t\Model\Cliente;
    use Projeto\ti23t\Control\Control;

    session_start();
    //Coletar o objeto
    $clienteRecuperado = $_SESSION['cliente'];
    $controle = new Control($clienteRecuperado);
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
    <?php
        //Chamando o método de consulta, para mostrar todos os dados do cliente cadastrado
        echo $controle->consultarCliente();
    ?>
    <br><br>
    <a href="../index.php"><button>Voltar</button></a>
</body>
</html>