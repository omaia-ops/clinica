<?php
include("conecta.php");
$nome=$_POST['nome'];
$idade=$_POST['idade'];
$transtorno=$_POST['transtorno'];
$data=$_POST['data'];
$relatorio=$_POST['relatorio'];

mysqli_query($conexao,"INSERT INTO `consultas`(`id_consulta`, `nome`, `idade`, `transtorno`, `data`, `relatorio`) VALUES (default, '$nome','$idade','$transtorno','$data','$relatorio')");

if($_POST){
header("location:marcarconsulta.php");
}
?>