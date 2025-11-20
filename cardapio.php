<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio - Hora do Café</title>
    <link rel="stylesheet" href="cardapio.css" type="text/css">
</head>
<body>
    <header>
        <h1 class="titulo">Cardápio</h1>
    </header>

    <div class="cardapio">
        <!-- Café -->
        <div class="item-box">
            <img src="cafe.jpg" class="item-img" alt="Café">
            <p class="item-nome">Café</p>
            <p class="preco">R$ 10,00</p>
            <input type="checkbox" class="item" value="10" id="cafe">
            <label for="cafe">Adicionar</label>
        </div>

        <!-- Chá Gelado -->
        <div class="item-box">
            <img src="cha-gelado.jpg" class="item-img" alt="Chá Gelado">
            <p class="item-nome">Chá Gelado</p>
            <p class="preco">R$ 5,00</p>
            <input type="checkbox" class="item" value="5" id="cha">
            <label for="cha">Adicionar</label>
        </div>

        <!-- Pão de Queijo -->
        <div class="item-box">
            <img src="pao.jpg" class="item-img" alt="Pão de Queijo">
            <p class="item-nome">Pão de Queijo</p>
            <p class="preco">R$ 7,00</p>
            <input type="checkbox" class="item" value="7" id="pao">
            <label for="pao">Adicionar</label>
        </div>

        <!-- Torta de Frango -->
        <div class="item-box">
            <img src="torta.jpg" class="item-img" alt="Torta de Frango">
            <p class="item-nome">Torta de Frango</p>
            <p class="preco">R$ 15,00</p>
            <input type="checkbox" class="item" value="15" id="torta">
            <label for="torta">Adicionar</label>
        </div>
    </div>

    <div class="resumo">
        <button onclick="calcularTotal()">Calcular Total</button>
        <h2>Total: R$ <span id="resultado">0,00</span></h2>
        <a href="index.php">Voltar</a>
    </div>

    <script src="comta.js"></script>
</body>
</html>
 

