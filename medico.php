<?php
include("conecta.php");
$nome=$_POST['nome'];
$sobrenome=$_POST['sobrenome'];
$idade=$_POST['idade'];
$especializacao=$_POST['especializacao'];
$email=$_POST['email'];
$telefone=$_POST['telefone'];

mysqli_query($conexao,"INSERT INTO `medicos`(`id_medico`, `nome`, `sobrenome`, `idade`, `especializacao`, `email`,`telefone`) VALUES (default, '$nome','$sobrenome','$idade','$especializacao','$email','$telefone')");

if($_POST){
header("location:cadastromed.php");
}
?>