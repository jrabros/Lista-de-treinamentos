<!DOCTYPE html>
<?php
    require_once "includes/banco.php";
?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treinamentos</title>
    <link rel="stylesheet" href="styles/style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

</head>
<body>
    <div>
        <?php
            $id = $_GET['id'];
            $q = "delete from treinamentos where id = $id LIMIT 1";
            $banco->query($q);
            echo "Treinamento excluido com sucesso!";
            echo "</br><a href='index.php'> <span class='material-icons'>arrow_back</span></a>"
        ?>
    </div>
</body>
</html>
    