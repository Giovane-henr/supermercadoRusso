<?php
include "mysqlconecta.php";

$nome = $_POST['nome'];
$descri = $_POST['descri'];
$preco = $_POST['compra'];
$venda = $_POST['venda'];
$forn_id = $_POST['forn'];

// Inserir produto
$query = mysqli_query($conexao, "
    INSERT INTO produtos (pro_nome, pro_descrição, pro_valor_compra, pro_valor_venda, pro_id_fornecedor) 
    VALUES ('$nome', '$descri', '$preco', '$venda', '$forn_id')
");

// Verificar se inseriu corretamente
if (!$query) {
    die("Erro ao inserir produto: " . mysqli_error($conexao));
}

// Buscar o ID do produto recém inserido
$result = mysqli_query($conexao, "
    SELECT pro_id 
    FROM produtos 
    WHERE pro_nome = '$nome' 
    ORDER BY pro_id DESC 
    LIMIT 1
");

if ($row = mysqli_fetch_assoc($result)) {
    $pro_id = $row['pro_id'];

    // Inserir no estoque
    $insert_estoque = mysqli_query($conexao, "
        INSERT INTO estoque (est_id_produto, est_nome_produto, est_quantidade) 
        VALUES ('$pro_id', '$nome', 0)
    ");

    if (!$insert_estoque) {
        die("Erro ao inserir no estoque: " . mysqli_error($conexao));
    }

} else {
    die("Erro ao buscar o ID do produto recém inserido.");
}

mysqli_close($conexao);
?>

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
            <h1>produto cadastrado com sucesso!<h1>
            <a href="gerenciamento_produtos.php">
        <button>voltar</button>
        </a>
        </div><div class="visual"></div>

    </div>
</body>
</html>
