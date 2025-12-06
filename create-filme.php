<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = $_POST["titulo"];
    $genero = $_POST["genero"];
    $ano = $_POST["ano"];
    $diretor = $_POST["diretor"];

    $sql = "INSERT INTO filmes (titulo, genero, ano, diretor) 
            VALUES ('$titulo', '$genero', '$ano', '$diretor')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erro ao salvar filme: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Filme</title>
</head>
<body>
    <h1>Cadastrar Novo Filme</h1>

    <form method="POST">
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>

        <label>Gênero:</label><br>
        <input type="text" name="genero" required><br><br>

        <label>Ano:</label><br>
        <input type="number" name="ano" required><br><br>

        <label>Diretor:</label><br>
        <input type="text" name="diretor" required><br><br>

        <button type="submit">Salvar</button>
    </form>

    <br>
    <a href="index.php">Voltar</a>
</body>
</html>
