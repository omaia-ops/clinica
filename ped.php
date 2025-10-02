<?php
include("conecta.php");
$cliente=$_POST['nome_cliente'];
$nome_item=$_POST['nome_item'];
$valor=$_POST['valor'];
$endereco=$_POST['endereco'];

mysqli_query($conexao,"INSERT INTO `pedidos`(`id_pedido`, `nome_cliente`, `nome_item`, `valor`, `endereco`) VALUES (default, '$cliente','$nome_item','$valor','$endereco')");

if($_POST){
header("location:pedidos.php");
}
?>