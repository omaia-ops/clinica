<?php
include("conecta.php");
$id = intval($_GET['id']);

$sql_livro = "SELECT * FROM pedidos WHERE id_pedido=$id";
$query = $conexao->query($sql_livro) or die($conexao->error);
$dados = $query->fetch_assoc();

if (count($_POST) > 0) {
    $cliente = $_POST['nome_cliente'];
    $nome_item = $_POST['nome_item'];
    $valor = $_POST['valor'];
    $endereco = $_POST['endereco'];

    $erro = "";
    if (empty($cliente)) {
        $erro = "Preencha o Nome!";
    }
    if (empty($nome_item)) {
        $erro = "Preencha o Nome do Item!";
    }
    if (empty($valor)) {
        $erro = "Preencha o Valor!";
    }
    if (empty($endereco)) {
        $erro = "Preencha o Endereço!";
    }
    if ($erro) {
        echo "<p style='color:red;'</p>";
    } else {
        $sql = "UPDATE `pedidos` SET `id_pedido`='$id',`nome_item`='$nome_item',`valor`='$valor',`endereco`='$endereco' WHERE id_pedido=$id";
        $dados_atualizados = $conexao->query($sql) or die($conexao->error);
        if ($dados_atualizados) {
            header('location:lista_pedidos.php');
        } else {
            die("error:Não atualizado $sql");
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pedido</title>
    <link rel="stylesheet" href="editar.css">
</head>

<body>

    <form method="POST" action="">
        <label for="nome_cliente">Nome do Cliente:</label>
        <input type="text" id="nome_cliente" name="nome_cliente" required />

        <label for="nome_cliente">Nome do Item:</label>
        <input type="text" id="nome_item" name="nome_item" required />

        <label for="valor">Valor da Mercadoria:</label>
        <input type="number" id="valor" name="valor" required />

        <label for="endereco">Endereço:</label>
        <input type="text" id="endereco" name="endereco" required />


        <input type="submit" value="Registrar" name="Registrar" />
    </form>
</body>

</html>