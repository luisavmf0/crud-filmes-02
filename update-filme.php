<?php
include 'db.php';
$id = $_GET['id'];

$sql = "SELECT * FROM filmes WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $titulo = $_POST['titulo'];
  $genero = $_POST['genero'];
  $ano = $_POST['ano'];
  $diretor = $_POST['diretor'];

  $sql = "UPDATE filmes SET 
            titulo='$titulo', 
            genero='$genero', 
            ano='$ano', 
            diretor='$diretor'
          WHERE id=$id";

  if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    exit();
  } else {
    echo "Erro: " . $conn->error;
  }
}
?>

<form method="POST">
  <h2>Editar Filme</h2>
  <label>Título:</label><br>
  <input type="text" name="titulo" value="<?= $row['titulo'] ?>" required><br>
  <label>Gênero:</label><br>
  <input type="text" name="genero" value="<?= $row['genero'] ?>"><br>
  <label>Ano:</label><br>
  <input type="number" name="ano" value="<?= $row['ano'] ?>"><br>
  <label>Diretor:</label><br>
  <input type="text" name="diretor" value="<?= $row['diretor'] ?>"><br><br>
  <button type="submit">Atualizar</button>
</form>

<a href="index.php">Voltar</a>
