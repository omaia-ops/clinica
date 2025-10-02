<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cadastro de Consulta</title>
  <link rel="stylesheet" href="marcarconsulta.css" />
</head>

<body>
  <form method="POST" action="livros.php">
    <h1>🩺 Cadastro de Consulta</h1>

    <label for="nome">Nome do Paciente:</label>
    <input type="text" id="nome" name="nome" required />

    <label for="idade">Idade:</label>
    <input type="text" id="idade" name="idade" required />

    <label for="transtorno">Transtorno:</label>
    <input type="text" id="transtorno" name="transtorno" required />

    <label for="data">Data da Consulta:</label>
    <input type="date" id="data" name="data" required />

    <label for="relatorio">Relatório:</label>
    <input type="text" id="relatorio" name="relatorio" required />

    <input type="submit" value="Registrar" name="Registrar" />
  </form>
</body>

</html>
