<!DOCTYPE html>
<?php
    require_once "includes/banco.php";
    require_once "includes/funcoes.php";
?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treinamentos</title>
    <link rel="stylesheet" href="styles/style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

</head>
<body>
    <div class="container">
        <?php
            $id = $_GET['id'];
            $q = "delete from treinamentos where id = $id LIMIT 1";
            $banco->query($q);
            echo "<div class='alert alert-success'>
                Treinamento exluido!</div></br>";
            echo back();
        ?>
    </div>
</body>
</html>
    