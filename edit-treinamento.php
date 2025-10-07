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
            if(isset($_GET['id'])){
                require "edit-treinamento-form.php";
            } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $situacao = $_POST['situacao'] ?? '';
                $id = $_POST['id'];
                $q = "update treinamentos set situacao = '$situacao' where id = '$id' limit 1";   
                $banco->query($q);
                echo "Atualizado com sucesso!";
                echo "</br> <a href='index.php'> <span class='material-icons'>arrow_back</span></a>";
                } else {
                echo "Falha <a href='index.php'> <span class='material-icons'>arrow_back</span></a>";
            }  
            echo back();
        ?>
    </div>
    
</body>
</html>
    