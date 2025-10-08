
<header class="container text-center text-primary"><h1>Novo treinamento</h1></header>

<form action="new-treinamento.php" method="post">
    <table class="table table primary">
        <tr><td><input type="text" name="D7" id="D7" maxlength="8" size="170" required placeholder="D7...">
        <tr><td><input type="text" name="cv" id="cv" maxlength="1" placeholder="Caminhões ou Vans [V, C]" size="170">
        <tr><td><input type="text" name="nome" id="nome" required placeholder="Nome Completo" size="170">
        <tr><td><input type="text" name="filial" id="filial" required placeholder="Filial" size="170">
        <tr><td>Data Inicio <input type="date" name="data" id="data">
        Data Final <input type="date" name="datafinal" id="datafinal">
        <tr><td> <input type="text" name="cod" id="cod" placeholder="Código do curso" size="20" class="bordered">
        <input type="text" name="nome_curso" size="50" placeholder="Nome do curso">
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