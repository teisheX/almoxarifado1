<?php
include("conexao.php");

$erro = '';
$sucesso = '';

// Inserir ou editar usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    $id = $_POST['id'] ?? null;

    if ($login === '' || $senha === '') {
        $erro = "Preencha todos os campos!";
    } else {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        if ($id) {
            // Editar
            $stmt = $conn->prepare("UPDATE usuarios SET login = ?, senha = ? WHERE id = ?");
            $stmt->bind_param("ssi", $login, $senhaHash, $id);
            if ($stmt->execute()) {
                $sucesso = "Usuário atualizado com sucesso!";
            } else {
                $erro = "Erro ao atualizar usuário!";
            }
        } else {
            // Inserir
            $stmt = $conn->prepare("INSERT INTO usuarios (login, senha) VALUES (?, ?)");
            $stmt->bind_param("ss", $login, $senhaHash);
            if ($stmt->execute()) {
                $sucesso = "Usuário alterado com sucesso!";
            } else {
                $erro = "Erro ao alterar usuário!";
            }
        }
    }
}

// Deletar usuário
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $sucesso = "Usuário deletado com sucesso!";
    } else {
        $erro = "Erro ao deletar usuário!";
    }
}

// Listar usuários
$result = $conn->query("SELECT id, login FROM usuarios ORDER BY id DESC");
$usuarios = $result->fetch_all(MYSQLI_ASSOC);

// Carregar dados para edição
$usuario_editar = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT id, login FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $usuario_editar = $res->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Usuários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h2>Gerenciar Usuários</h2>

    <?php if($erro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if($sucesso): ?>
        <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <div class="card p-3 mb-4">
    <h4><?= $usuario_editar ? "Editar Usuário" : "Cadastrar Novo Usuário" ?></h4>
    <form method="POST" class="d-flex gap-2 align-items-center">
        <?php if($usuario_editar): ?>
            <input type="hidden" name="id" value="<?= $usuario_editar['id'] ?>">
        <?php endif; ?>

        <div class="card p-3 mb-4">
    <h4><?= $usuario_editar ? "Editar Usuário" : "Cadastrar Novo Usuário" ?></h4>
    <form method="POST">
        <?php if($usuario_editar): ?>
            <input type="hidden" name="id" value="<?= $usuario_editar['id'] ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label>Login</label>
            <input type="text" name="login" class="form-control" value="<?= htmlspecialchars($usuario_editar['login'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label>Senha</label>
            <input type="password" name="senha" class="form-control" required>
        </div>

        <div class="d-flex gap-2">
            <!-- Botão Alterar (submit) -->
            <button type="submit" class="btn btn-warning">
                Alterar
            </button>

            <!-- Botão Cadastrar (link para outra página) -->
            <a href="usuarios.php" class="btn btn-primary">
                Cadastrar
            </a>
        </div>
        </form>
           </div>


    <h4>Usuários Cadastrados</h4>
    <div class="container">
    

    <?php if($erro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if($sucesso): ?>
        <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    
   

    <div class="card p-3 mb-4">
        <h4><?= $usuario_editar ? "Editar Usuário" : "Cadastrar Novo Usuário" ?></h4>

    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Login</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($usuarios as $usuario): ?>
                <tr>
                    <td><?= $usuario['id'] ?></td>
                    <td><?= htmlspecialchars($usuario['login']) ?></td>
                    <td>
                        <a href="?edit=<?= $usuario['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="?delete=<?= $usuario['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                        <a href="usuarios.php" class="btn btn-success">Novo Usuário</a>

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
