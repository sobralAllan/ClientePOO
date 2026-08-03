<?php
    namespace Projeto\ti23t\View;
    require_once('../Model/Cliente.php');
    require_once('../Control/ClienteControl.php');
    require_once('../DAO/Atualizar.php');
    require_once('../DAO/Conexao.php');
    use Projeto\ti23t\Model\Cliente;
    use Projeto\ti23t\Control\Control;
    use Projeto\ti23t\DAO\Atualizar;
    use Projeto\ti23t\DAO\Conexao;
    //Iniciar a sessão
    //session_start();
    //$clienteRecuperado = $_SESSION["cliente"];
    //$controle = new Control($clienteRecuperado);//Para acessar os métodos de atualização
    $atualizar = new Atualizar();
    $conexao   = new Conexao();
    $resultado = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Cliente</title>
</head>
<body>
    <h1>Atualizar Cliente</h1>
    <form method="POST">
        <label>Código: </label>
        <input type="number" name="codigo" id="codigo"/>
        <br><br>
        <label>Escolha o campo que deseja atualizar:</label>
        <select name="campo" id="campo">
            <option value="nome">Nome</option>
            <option value="telefone">Telefone</option>
            <option value="endereco">Endereço</option>
            <option value="dataDeNascimento">Data de Nascimento</option>
        </select>
        <br><br>
        <label>Informe o novo dado</label>
        <input type="text" name="dado" id="dado"/>  
        <br><br>
        <button type="submit">Atualizar
            <?php
                $codigo   = $_POST['codigo'];
                $campo    = $_POST['campo'];
                $novoDado = $_POST['dado'];

                $resultado = $atualizar->atualizarCliente($conexao, $codigo, $campo, $novoDado);
            ?>
        </button>
    </form>
    <?php
        echo $resultado;
    ?>
    <br>
    <a href="../index.php"><button>Voltar</button></a>
</body>
</html>