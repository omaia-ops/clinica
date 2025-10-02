<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Listagem de Pedidos</title>
  <link rel="stylesheet" href="lista_pedidos.css" />
</head>

<body>
  <div class="container">
    <h1>📋 Listagem de Pedidos</h1>

    <button class="btn voltar" onclick="voltar()">← Voltar</button>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome do Cliente</th>
          <th>Valor da Mercadoria</th>
          <th>Endereço</th>
          <th colspan="2">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include_once("conecta.php");
        $dados = mysqli_query($conexao, "SELECT * FROM pedidos");
        while ($item = mysqli_fetch_array($dados)) {
        ?>
          <tr>
            <td><?= $item['id_pedido'] ?></td>
            <td><?= $item['nome_cliente'] ?></td>
            <td>R$ <?= number_format($item['valor'], 2, ',', '.') ?></td>
            <td><?= $item['endereco'] ?></td>
            <td><a class="btn edit" href="EditarPedidos.php?id=<?= $item['id_pedido']; ?>">✏️</a></td>
            <td><button class="btn delete" onclick="verifica('<?= $item['id_pedido']; ?>')">🗑️</button></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <script>
    function voltar() {
      window.location = "menugeral.php";
    }

    function verifica(recid) {
      if (confirm("Você tem certeza que deseja excluir esse pedido?")) {
        window.location = "excluir_pedidos.php?id=" + recid;
      }
    }
  </script>
</body>

</html>
