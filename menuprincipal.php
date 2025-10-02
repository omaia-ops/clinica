<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Clínica Saúde | Menu Principal</title>
  <style>
    /* Reset básico */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9f9f9;
      color: #333;
      line-height: 1.6;
    }

    /* Navbar */
    nav {
      background-color: #004d99;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: #fff;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    nav .logo {
      font-size: 1.5rem;
      font-weight: 700;
      letter-spacing: 1px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 1.5rem;
    }

    nav ul li a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      padding: 0.3rem 0.5rem;
      transition: background-color 0.3s ease;
      border-radius: 4px;
    }

    nav ul li a:hover,
    nav ul li a:focus {
      background-color: #003366;
      outline: none;
    }

    /* Conteúdo principal */
    main {
      max-width: 900px;
      margin: 2rem auto;
      padding: 0 1rem;
    }

    main h1 {
      color: #004d99;
      margin-bottom: 1rem;
    }

    main p {
      font-size: 1.1rem;
    }

    /* Footer básico */
    footer {
      text-align: center;
      padding: 1rem;
      margin-top: 3rem;
      font-size: 0.9rem;
      color: #777;
      border-top: 1px solid #ddd;
    }
  </style>
</head>
<body>
  <nav>
    <div class="logo">Clínica Saúde!</div>
    <ul>
      <li><a href="menucadastros.php">Cadastrar-se</a></li>
      <li><a href="sobre.php">Sobre</a></li>
      <li><a href="pedidos.php">Pedidos</a></li>
      <li><a href="marcarconsulta.php">Consultas</a></li>
      <li><a href="contato.php">Contato</a></li>
    </ul>
  </nav>

  <main>
    <h1>Bem-vindo à Clínica Saúde</h1>
    <p>Oferecemos atendimento de qualidade com profissionais especializados para cuidar da sua saúde e bem-estar. Navegue pelo nosso site para conhecer nossos serviços, equipe e formas de contato.</p>
  </main>

  <footer>
    &copy; 2025 Clínica Saúde. Todos os direitos reservados.
  </footer>
</body>
</html>
