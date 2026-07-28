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
        <input type="number" name="codigo" id="codigo" value="<?php echo $clienteRecuperado->codigo;?>" disabled/>
        <br>
        <label>Nome: </label>
        <input type="text" name="nome" id="nome" value="<?php echo $clienteRecuperado->nome;?>"/>
        <br>
        <label>Telefone: </label>
        <input type="text" name="telefone" id="telefone" value="<?php echo $clienteRecuperado->telefone;?>"/>
        <br>
        <label>Endereço: </label>
        <input type="text" name="endereco" id="endereco" value="<?php echo $clienteRecuperado->endereco;?>"/>
        <br>
        <label>Data de Nascimento: </label>
        <input type="date" name="dataDeNascimento" id="dataDeNascimento" value="<?php echo $clienteRecuperado->dataDeNascimento;?>"/>
        
        <button type="submit">Atualizar
            <?php
                $resultadoNome     = $controle->atualizarNome($_POST['nome']);
                $resultadoTelefone = $controle->atualizarTelefone($_POST['telefone']);
                $resultadoEndereco = $controle->atualizarEndereco($_POST['endereco']);
                $resultadoData     = $controle->atualizarData($_POST['dataDeNascimento']); 
            ?>
        </button>
    </form>
    <?php
        echo $resultadoNome."<br>".$resultadoTelefone."<br>".$resultadoEndereco."<br>".$resultadoData;
    ?>
    <br>
    <a href="../index.php"><button>Voltar</button></a>
</body>
</html>