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
                    echo "Sucesso </br><a href='index.php'> <span class='material-icons'>arrow_back</span></a>";
                } else {
                    echo "Falha!";
                }
            }   
        ?>
    </div>
</body>
</html>