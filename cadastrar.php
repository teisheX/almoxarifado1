<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
?>

<?php
include("conexao.php");

$nome = $_POST['nome'];
$quantidade = $_POST['quantidade'];
$categoria = $_POST['categoria'];
$marca = $_POST['marca'];
$Time = $_POST['Time'];
$modelo = $_POST['modelo'];
$baia = $_POST['baia'];

$sql = "INSERT INTO itens (nome, quantidade, categoria,marca, Time, modelo, baia) VALUES ('$nome', $quantidade, '$categoria', '$marca','$Time','$modelo','$baia')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Item cadastrado com sucesso!'); window.location.href = 'index.php';</script>";
} else {
    echo "Erro: " . $conn->error;
}

$conn->close();
?>
