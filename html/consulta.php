<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bem vindo ao supermercado do Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div><div class="main">
            <img id="mainlogo" src="../imagens/logo.png">
            <form method = "POST" action="consulta_lote.php">
        <label>que deseja buscar?</label>
        <p>nome: <input type = "text" name="busca"><br></p>
    <input type="submit" value="Enviar">
    </form>

    <form action="gerenciamento_clientes.php">
        <input type="submit" value="voltar">
    </form>
        </div><div class="visual"></div>

    </div>
</body>
</html>

