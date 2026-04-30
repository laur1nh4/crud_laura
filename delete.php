<?php
include 'conexao.php';

$id = $_GET['id'];

$sql = "DELETE FROM usuarios WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Excluído com sucesso!";
} else {
    echo "Erro: " . $conn->error;
}
?>