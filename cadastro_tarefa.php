<?php
include 'db.php';

$sql2 = "SELECT * FROM usuario";
$result = $conn->query($sql2);

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $descricao = $_POST['descricao'];
    $setor = $_POST['setor'];
    $usuario = $_POST['usuario'];
    $prioridade = $_POST['prioridade'];

    $sql = "INSERT INTO tarefa (descricao, setor, id_usuario, prioridade) VALUE ('$descricao', '$setor', '$usuario', '$prioridade')";

    if ($conn->query($sql) === true) {
        echo "Novo registro criado com sucesso.";
    } else {
        echo "Erro " . $sql . '<br>' . $conn->error;
    }
    $conn->close();
}



?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>

<body>

    <form method="POST" action="cadastro_tarefa.php">

        <label for="descricao">Descrição:</label>
        <input type="text" name="descricao" required>

        <label for="setor">Setor:</label>
        <input type="text" name="setor" required>

        <label for="usuario">Usuário</label>
        <select name="usuario">
            <?php
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['nome']) . '</option>';
        }
            ?>
        </select>

        <label for="prioridade">Prioridade</label>
        <select name="prioridade">
        <option value="nulo">-</option>
        <option value="baixa">Baixa</option>
        <option value="media">Média</option>
        <option value="dificil">Difícil</option>
        </select>

        <input type="submit" value="Adicionar">

    </form>


</body>

</html>