<form action="/PontoEVirgula-Site/actions/adicionar_sacola.php" method="POST">

    <input type="hidden" name="tipo" value="livro">

    <label>ID do livro:</label>
    <input type="number" name="id" min="1" required>

    <label>Quantidade:</label>
    <input type="number" name="quantidade" min="1" value="1" required>

    <button type="submit">
        Adicionar à sacola
    </button>

</form>