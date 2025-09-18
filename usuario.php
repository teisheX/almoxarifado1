<?php
session_start();
include("conexao.php");

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($login === '' || $senha === '') {
        $erro = "Por favor, preencha todos os campos.";
    } else {
        // Verifica se já existe login igual
        $stmt_check = $conn->prepare("SELECT id FROM usuarios WHERE login = ?");
        $stmt_check->bind_param("s", $login);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();
        if ($res_check->num_rows > 0) {
            $erro = "Este login já está em uso.";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (login, senha) VALUES (?, ?)");
            $stmt->bind_param("ss", $login, $senhaHash);
            if ($stmt->execute()) {
                $sucesso = "Usuário cadastrado com sucesso!";
            } else {
                $erro = "Erro ao cadastrar usuário.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Cadastrar Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 400px;">
    <h2 class="mb-4 text-center">Cadastrar Usuário</h2>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="mb-3">
            <label for="login" class="form-label">Login</label>
            <input type="text" name="login" id="login" class="form-control" required autofocus />
        </div>

        <div class="mb-3">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" name="senha" id="senha" class="form-control" required />
        </div>

        <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
    </form>

    <div class="mt-3 text-center">
    <form action="criar_usuario.php" method="get" style="display: inline;">
        <button type="submit" class="btn btn-secondary">Voltar</button>
    </form>
</div>
</div>

</body>
</html>
