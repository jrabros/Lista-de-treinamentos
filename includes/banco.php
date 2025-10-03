<?php
    $banco = new Mysqli("localhost", "root", "", "treinamento");
    if ($banco->connect_errno) {
        echo "Falha na conexão com o banco de dados!";
    }
?>