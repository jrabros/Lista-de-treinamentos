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
            if(!isset($_POST['D7'])){
                require "new-treinamento-form.php";
            } else{
                $d7 = $_POST['D7'];
                $cv = $_POST['cv'];
                $nome = $_POST['nome'];
                $filial = $_POST['filial'];
                $inicio = $_POST['data'];
                $final = $_POST['datafinal'];
                $cod = $_POST['cod'];
                $nome_curso = $_POST['nome_curso'];
                $modo = $_POST['tipo'];
                $situacao = $_POST['situacao'];

                $q = "insert into treinamentos (D7, CouV, nome, filial, inicio, fim, cod, nome_curso, tipo, situacao) values ('$d7', '$cv', '$nome', '$filial', '$inicio', '$final', '$cod', '$nome_curso', '$modo', '$situacao')";
                 if($banco->query($q)){         
                    echo "<div class='alert alert-success'>
                    Treinamento registrado com sucesso!</div>";
                } else {
                    echo "<div class='alert alert-danger'>
                    Falha ao registrar!</div>";
                }
            }
            echo back();
        ?>
    </div>
</body>
</html>