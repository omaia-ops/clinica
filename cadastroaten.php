<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atendentes</title>
    <link rel="stylesheet" href="cadastro.css">
</head>

<body>

    <form method="POST" action="atendente.php">
        <h1>✨ Cadastro de Atendentes</h1>

        <label for="text">Nome:</label>
        <input type="text" id="nome" name="nome" required><br>
        <label for="text">Sobrenome:</label>
        <input type="text" id="sobrenome" name="sobrenome" required><br>
        <label for="text">Idade:</label>
        <input type="number" id="idade" name="idade" required><br>
        <label for="text">CPF:</label>
        <input type="text" id="cpf" name="cpf" required><br>
        <label for="text">Telefone:</label>
        <input type="number" id="number" name="telefone" required><br>
        <label for="text">E-mail:</label>
        <input type="email" id="email" name="email" required><br>
        <br>
        <a href=".php"><input type="submit" value="Cadastrar" name="Cadastrar"></a>
    </form>
</body>

</html>