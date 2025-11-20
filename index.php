<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hora do Café - Cadastro</title>
    <link rel="stylesheet" href="login.css" type="text/css">
</head>
<body>
    <header class="topo">
        <h1>Hora do café</h1>
        <p>Entre em contato: ☎ (83)98744-456</p>
    </header>

    <form action="salvar.php" method="post">
        <h2>Cadastro</h2>
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <button type="submit">Entrar no Cardápio</button>
    </form>
</body>
</html>
 
