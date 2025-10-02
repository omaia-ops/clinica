<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Consultas</title>
  <link rel="stylesheet" href="pedi.css" />
</head>

<body>
  <form method="POST" action="ped.php">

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