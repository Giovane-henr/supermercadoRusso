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

<table>
    <tr>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Código</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Nome</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>descricao</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>compra</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>venda</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>fornecedor</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Excluir?</b></font></td>
    
    <?php
    include "mysqlconecta.php";

    $id = $_GET['id'];
    
    
    $query = mysqli_query($conexao, "SELECT pro_id, pro_nome, pro_descrição, pro_valor_compra, pro_valor_venda, pro_id_fornecedor 
                                     FROM produtos 
                                     WHERE pro_id='$id'") or die ("erro1000: Erro na consulta ao cliente: " . mysqli_error($conexao));

    while($saida = mysqli_fetch_array($query)){
        $cod = $saida[0];
        $nome = $saida[1];
        $descri = $saida[2];     
        $compra = $saida[3];   
        $venda = $saida[4];  
        $forn = $saida[4];  

        echo "<tr bgcolor=#EBEAFF>";
        
        // Coluna Código
        echo "<td><font size=1>".htmlspecialchars($cod)."</font></td>"; 
  
        echo "<td><font size=1>".htmlspecialchars($nome)."</font></td>";

        echo "<td><font size=1>".htmlspecialchars($descri)."</font></td>";

        echo "<td><font size=1>".htmlspecialchars($compra)."</font></td>";

        echo "<td><font size=1>".htmlspecialchars($venda)."</font></td>";

        echo "<td><font size=1>".htmlspecialchars($forn)."</font></td>";

        echo "<td><font size=1><A HREF=excluir_produto.php?id=".urlencode($cod).">SIM</A></font></td>";
        
        echo "</tr>";
    }
    
    mysqli_close($conexao);
    ?>
    
</table>
        </div><div class="visual"></div>

    </div>
</body>
</html>