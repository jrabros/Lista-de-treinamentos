<!DOCTYPE html>
<?php
    require_once "includes/banco.php";
    $ordem = $_GET['ord'] ?? "";
    $search = $_GET['search'] ?? "";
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
    <header>
    <div class="container">
        <h1 class="text-center text-primary">Treinamentos Mallon</h1>
        <form method="get" action="index.php"><p>Ordenar
            <a href="index.php?ord=data&search=<?php echo $search;?>">Data</a> |
            <a href="index.php">Todos</a></br>
            <input type="text" name="search" id="search" placeholder="Search...">
            <a href="new-treinamento.php" id="nt">Novo treinamento</a>
        </form>
    </header>
    </div>
    <div class="container-fluid p-3">     
            <?php
            $q = "select t.id, t.D7, c.vansoucaminhao, t.nome, t.filial, DATE_FORMAT(t.inicio, '%d-%m-%Y') as data_formatada, DATE_FORMAT(t.fim, '%d-%m-%Y') as data_formatada2, t.cod, t.tipo, t.situacao from treinamentos t join couv c on t.CouV = c.cod";
            if(!empty($search)){
                $q .= " where nome like '%$search%' or filial like '%$search%' or cod like '%$search%' or tipo like '%$search%' or situacao like '%$search%'";
            }
            if($ordem == "data"){
                $q .= " order by inicio asc";
            }
            $busca = $banco->query($q);
            echo "<table class='table table-hover table-bordered'>
                <thead class='text-center'>
                    <tr>
                        <th>D7
                        <th>Caminhões / Vans
                        <th>Nome
                        <th>Filial
                        <th>Inicio
                        <th>Fim
                        <th>Código
                        <th>Modo
                        <th>Situação
                    <th>Editar
                </thead>";
            if (!$busca) {
                    echo "Falha na busca";
            } else {
                while ($reg = $busca->fetch_object()) {
                echo "<tbody><tr><td>$reg->D7
                    <td>$reg->vansoucaminhao
                    <td>$reg->nome
                    <td>$reg->filial
                    <td>$reg->data_formatada
                    <td>$reg->data_formatada2
                    <td>$reg->cod
                    <td>$reg->tipo
                    <td>$reg->situacao
                    <td><i class= 'material-icons'><a href='edit-treinamento.php?id=$reg->id'>edit</a></i>";
                }
                echo "</tbody></table>";
            }
            // while ($reg = $busca->fetch_object()) {
            //     echo "<tr><td>$reg->D7
            //     <td>$reg->CouV
            //     <td>$reg->nome
            //     <td>$reg->filial
            //     <td>$reg->data_formatada
            //     <td>$reg->data_formatada2
            //     <td>$reg->cod
            //     <td>$reg->tipo
            //     <td>$reg->situacao
            //     <td><i class= 'material-icons'><a href='edit-treinamento.php?id=$reg->id'>edit</a></i>";
            //     }
            // }
            // <div class='row p-1'>
            //     <div class='col-1 border border primary bg-primary text-white'>$reg->D7</div>
            //     <div class='col border border primary bg-primary text-white'>$reg->CouV</div>
            //     <div class='col-2 border border primary bg-primary text-white'>$reg->nome</div>
            //     <div class='col-2 border border primary bg-primary text-white'>$reg->filial</div>
            //     <div class='col border border primary bg-primary text-white'>$reg->data_formatada</div>
            //     <div class='col border border primary bg-primary text-white'>$reg->data_formatada2</div>
            //     <div class='col border border primary bg-primary text-white'>$reg->cod</div>
            //     <div class='col border border primary bg-primary text-white'>$reg->tipo</div>
            //     <div class='col border border primary bg-primary text-white'>$reg->situacao</div>
            //     <div class='col'><i class= 'material-icons'><a href='edit-treinamento.php?id=$reg->id'>edit</a></i></div>
            //     </div>
            ?>
    </div>
</body>
</html>