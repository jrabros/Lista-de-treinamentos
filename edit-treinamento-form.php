<?php
    $id = $_GET['id'];
    $q = "select * from treinamentos where id = '$id'";
    $busca = $banco->query($q);
    $reg = $busca->fetch_object();
?>

<header>
    <h1 class="text-center text-primary">Editando treinamento</h1>
</header>
<form action="edit-treinamento.php" method="post">
    <input type="hidden" name="id" value="<?php echo $reg->id;?>">
    <table>
        <tr><td>D7 <input type="text" name="D7" id="D7" size="10" maxlength="8" required value="<?php echo $reg->D7;?>" readonly>
        <tr><td>Caminhões ou Vans  <input type="text" name="cv" id="cv" size = "8" maxlength="1" value="<?php echo $reg->CouV;?>" readonly>
        <tr><td>Nome Completo <input type="text" name="nome" id="nome" size= "50" value="<?php echo $reg->nome;?>" readonly >
        <tr><td>Filial <input type="text" name="filial" id="filial" value="<?php echo $reg->filial;?>" readonly>
        <tr><td>Data Inicio <input type="text" name="data" id="data" value="<?php echo $reg->inicio;?>" readonly>
        Data Final <input type="text" name="datafinal" id="datafinal" value="<?php echo $reg->fim;?>" readonly>
        <tr><td>Código do curso <input type="text" name="cod" id="cod" size="8" value="<?php echo $reg->cod;?>" readonly >
        Nome do curso <input type="text" name="nome_curso" size="50" value="<?php echo $reg->nome_curso;?>" readonly>
        <tr><td>Modo <input type="text" value="<?php echo $reg->tipo;?>" readonly >
        <label for="situacao">Situação:</label>
        <select name="situacao" id="situacao" required>
            <option value="Registrado" <?= $reg->situacao == "Registrado" ? "selected" : "" ?>>Registrado</option>
            <option value="Concluído" <?= $reg->situacao == "Concluído" ? "selected" : "" ?>>Concluído</option>
            <option value="Em breve" <?= $reg->situacao == "Em breve" ? "selected" : "" ?>>Em breve</option>
        </select>
        <tr><td><input type="submit"  class="btn btn-primary" value="Atualizar">
        <a href="delete-treinamento.php?id=<?php echo $reg->id; ?>" onclick="return confirm('Tem certeza de que deseja deletar este treinamento?')">
                <button type="button" class="btn btn-danger">Deletar treinamento</button>
            </a>
    </table>
</form>