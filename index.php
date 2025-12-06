<?php
include 'db.php';

$sql = "SELECT * FROM filmes";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Filmes</title>
</head>
<body>
  <h1>🎬 Lista de Filmes</h1>
  <a href="create-filme.php">Adicionar Filme</a>
  <table border="1" cellpadding="8">
    <tr>
      <th>ID</th>
      <th>Título</th>
      <th>Gênero</th>
      <th>Ano</th>
      <th>Diretor</th>
      <th>Ações</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['titulo']}</td>
                <td>{$row['genero']}</td>
                <td>{$row['ano']}</td>
                <td>{$row['diretor']}</td>
                <td>
                  <a href='update-filme.php?id={$row['id']}'>Editar</a> |
                  <a href='delete-filme.php?id={$row['id']}'>Excluir</a>
                </td>
              </tr>";
      }
    } else {
      echo "<tr><td colspan='6'>Nenhum filme cadastrado.</td></tr>";
    }
    ?>
  </table>
</body>
</html>
