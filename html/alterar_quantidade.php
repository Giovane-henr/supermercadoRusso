<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alterar Produto | Supermercado Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">
        <div class="listra"></div>
        <div class="main">
            <h1>Alterar quantidade em estoque</h1>
            <?php
            include "mysqlconecta.php";

            $id = $_GET["id"];
            session_start();

            // Buscar dados do produto selecionado
            $query = mysqli_query($conexao, "
            SELECT est_id_produto, est_nome_produto, est_quantidade
            FROM estoque WHERE est_id_produto = '$id'
            ORDER BY est_id_produto") or die('Erro de SQL: ' . mysqli_error($conexao));

            while ($saida = mysqli_fetch_array($query)) {
                $cod          = htmlspecialchars($saida['est_id_produto']);
                $nome         = htmlspecialchars($saida['est_nome_produto']);
                $quantidade         = htmlspecialchars($saida['est_quantidade']);
                $_SESSION['cod'] = $cod;

                echo '<form method="POST" action="alterar1_quantidade.php">';
    
                echo '<h2>Código: '.$cod.'</h2>';
    
                echo '<h2 >Nome do Produto: '.$nome.'</h2><br>';

                echo '<h2>quantidade: '.$quantidade.'</h2><br>';

                echo '<label for="quanti">quantidade adicional:</label><br>';
                echo '<input id="quanti" name="quanti" type="number"></input><br><br>';



                echo '<input type="submit" value="Salvar adição">';
                echo '</form>';
            }
            
            mysqli_close($conexao);
            ?>
        </div>
        <div class="visual"></div>
    </div>
</body>
</html>
