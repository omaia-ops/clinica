<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Médico</title>
    <link rel="stylesheet" href="cadastro.css">
</head>

<body>
    <form method="POST" action="medico.php">
        <h1>🩺 Cadastro de Médico</h1>

        <label for="text">Nome:</label>
        <input type="text" id="titulo" name="titulo" required><br>
        <label for="text">Sobrenome:</label>
        <input type="text" id="sobrenome" name="sobrenome" required><br>
        <label for="text">Idade:</label>
        <input type="text" id="autor" name="autor" required><br>

        <label for="text">Especialização:</label>
        <select name="especializacao" id="especializacao" riquered>
            <option disabled selected>Seleciona Uma das Categorias!</option>
            <option value="pediatria">Pediatria</option>
            <option value="radiologia">Radiologia</option>
            <option value="oftalmologia ">Oftalmologia </option>
            <option value="cardiologia">Cardiologia</option>
            <option value="ortopedia">Ortopedia</option>
            <option value="ginecologia">Ginecologista</option>
            <option value="anestesiologia">anestesiologia</option>
            <option value="cirurgia-geral">Cirurgia Geral</option>
        </select>
        <label for="text">E-mail:</label>
        <input type="email" id="email" name="email" required><br>
        <label for="text">Telefone:</label>
        <input type="number" id="number" name="telefone" required><br>
        <br>
        <center>
            <input type="submit" value="Registrar" name="Registrar"></a>
        </center>
    </form>
</body>

</html>