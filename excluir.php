<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include("conexao.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM itens WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if($stmt->execute()) {
        header("Location: listar.php?msg=Item excluído com sucesso");
        exit;
    } else {
        echo "Erro ao excluir o item.";
    }

    $stmt->close();
} else {
    echo "ID inválido.";
}

$conn->close();
?>
