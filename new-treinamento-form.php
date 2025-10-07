
<h1>Novo treinamento</h1>
<form action="new-treinamento.php" method="post">
    <table>
        <tr><td>D7 <input type="text" name="D7" id="D7" size="10" maxlength="8" required>
        <tr><td>Caminhões ou Vans  <input type="text" name="cv" id="cv" size = "8" maxlength="1">
        <tr><td>Nome Completo <input type="text" name="nome" id="nome" size= "50" required>
        <tr><td>Filial <input type="text" name="filial" id="filial" required>
        <tr><td>Data Inicio <input type="date" name="data" id="data">
        Data Final <input type="date" name="datafinal" id="datafinal">
        <tr><td>Código do curso <input type="text" name="cod" id="cod" size="8" >
        Nome do curso <input type="text" name="nome_curso" size="50">
        <tr><td>Modo <select name="tipo" id="tipo">
            <option value="Presencial">Presencial</option>
            <option value="Virtual">Virtual</option>
            <option value="Digital">Digital</option>
        </select>
        Situação <select name="situacao" id="situacao">
            <option value="Registrado">Registrado</option>
            <option value="Concluído">Concluído</option>
            <option value="Em breve">Em breve</option>
        </select>
        <tr><td><input type="submit" class="btn btn-primary" value="Salvar">
    </table>
</form>