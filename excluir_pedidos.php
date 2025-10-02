<?php
include_once("conecta.php");
$recid = intval($_GET['id']);
mysqli_query($conexao, "DELETE FROM pedidos WHERE id_pedido=$recid");

header("location:lista_pedidos.php");