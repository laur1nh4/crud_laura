<?php
include 'conexao.php';

$sql = "SELECT * FROM usuarios";
$result = $conn->query($sql);
?>

<h2>Lista de Usuários</h2>

<a href="create.php">Novo Usuário</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Ações</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['nome']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>
        <a href="editar.php?id=<?php echo $row['id']; ?>">Editar</a>
        <a href="delete.php?id=<?php echo $row['id']; ?>">Excluir</a>
    </td>
</tr>
<?php } ?>

</table>