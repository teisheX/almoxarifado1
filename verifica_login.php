<?php
session_start();
include("conexao.php");

$login = $_POST['login'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE login = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($senha, $user['senha'])) {
        $_SESSION['usuario'] = $user['login'];
        header("Location: index.php");
        exit;
    }
}

$_SESSION['erro'] = "Login ou senha inválidos.";
header("Location: login.php");
exit;