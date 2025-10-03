<!DOCTYPE html>
<?php
    require_once "includes/banco.php";
?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treinamentos</title>
</head>
<body>
    <header>
        <h1>Treinamentos Mallon</h1>
        <p>Ordenar: 
            <a href="">Data</a> |
            <a href="">Tipo</a> |
            <a href="">Situação</a> |
            <a href="">Filial</a> |
            Buscar <input type="text" name="search" id="search"><input type="submit" value="Pesquisar">
        </p>
    </header>
    <table>
        <?php
            $busca = $banco->query("select * from treinamentos");
            if (!$busca) {
                echo "Falha na busca";
            } else {
                while ($reg = $busca->fetch_object()) {
                    echo "<tr><td>$reg->D7 |
                    <td>$reg->CouV |
                    <td>$reg->nome |
                    <td>$reg->filial |
                    <td>$reg->inicio |
                    <td>$reg->fim |
                    <td>$reg->cod |
                    <td>$reg->tipo |
                    <td>$reg->situacao";
                }
            }
        ?>
        
    </table>
</body>
</html>