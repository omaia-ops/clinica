<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cliente</title>
  <link rel="stylesheet" href="cadastro.css" />
</head>
<body>

  <form method="POST" action="cliente.php">
  <h1>👤 Cadastro de Consulta</h1>

    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" required />

    <label for="sobrenome">Sobrenome:</label>
    <input type="text" id="sobrenome" name="sobrenome" required />

    <label for="idade">Idade:</label>
    <input type="number" id="idade" name="idade" required />

    <label for="cpf">CPF:</label>
    <input type="text" id="cpf" name="cpf" required />

    <label for="telefone">Telefone:</label>
    <input type="number" id="telefone" name="telefone" required />

    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" required />

    <input type="submit" value="Cadastrar" name="Cadastrar" />
  </form>

</body>
</html>
