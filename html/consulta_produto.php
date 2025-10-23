<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Consulta de produtos | Supermercado Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div><div class="main">
            <img id="mainlogo" src="../imagens/logo.png">
            
            <h1>Consultar produtos</h1>

            <form method="POST" action="consulta_produto_lote.php">
                <label>Qual produto deseja buscar?</label>
                <p>Nome do produto: <input type="text" name="busca"><br></p>
                <input type="submit" value="Consultar">
            </form>

            <form action="gerenciamento_produtos.php">
                <input type="submit" value="Voltar ao Gerenciamento">
            </form>
        </div><div class="visual"></div>

    </div>
</body>
</html>