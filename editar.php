<?php
include("conexao.php");

// Verifica se o ID foi passado
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: listar.php");
    exit;
}

$id = intval($_GET['id']);
$erro = '';
$sucesso = '';

// Processa o formulário quando enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $quantidade = intval($_POST['quantidade']);
    $categoria = $_POST['categoria'];
    $marca = trim($_POST['marca']);
    $time = trim($_POST['time']);       // Novo campo
    $modelo = trim($_POST['modelo']);   // Novo campo
    $baia = intval($_POST['baia']);

    if ($nome === '' || $quantidade < 0 || $categoria === '' || $marca === '' || $time === '' || $modelo === ''|| $baia < 1 || $baia > 13) {
        $erro = "Por favor, preencha todos os campos corretamente.";
    } else {
        // Atualiza no banco
        $stmt = $conn->prepare("UPDATE itens SET nome = ?, quantidade = ?, categoria = ?, marca = ?, time = ?, modelo = ?, baia = ? WHERE id = ?");
        $stmt->bind_param("sissssii", $nome, $quantidade, $categoria, $marca, $time, $modelo, $baia, $id);

        if ($stmt->execute()) {
            $sucesso = "Item atualizado com sucesso!";
        } else {
            $erro = "Erro ao atualizar o item: " . $conn->error;
        }
    }
}


// Busca os dados atuais para preencher o formulário
$stmt = $conn->prepare("SELECT * FROM itens WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // ID inválido
    header("Location: listar.php");
    exit;
}

$item = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Editar Item</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body>
<div class="container mt-5">
    <a href="listar.php" class="btn btn-secondary mb-3">← Voltar</a> <!-- Botão Voltar -->

    <h2 class="mb-4">Editar Item - Almoxarifado de TI</h2>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form method="POST" class="shadow p-4 rounded bg-white">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome do Item</label>
            <input type="text" id="nome" name="nome" class="form-control" required value="<?= htmlspecialchars($item['nome']) ?>" />
        </div>
        <div class="mb-3">
            <label for="quantidade" class="form-label">Quantidade</label>
            <input type="number" id="quantidade" name="quantidade" class="form-control" required min="0" value="<?= $item['quantidade'] ?>" />
        </div>
        <div class="mb-3">
            <label for="categoria" class="form-label">Categoria</label>
            <select id="categoria" name="categoria" class="form-select" required>
                <?php
                $categorias = ['Periféricos', 'Redes', 'Hardware', 'Outros'];
                foreach ($categorias as $cat) {
                    $selected = ($item['categoria'] === $cat) ? 'selected' : '';
                    echo "<option value=\"$cat\" $selected>$cat</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" id="marca" name="marca" class="form-control" required value="<?= htmlspecialchars($item['marca']) ?>" />
        <br>
        <div class="mb-3">
            <label for="modelo" class="form-label">Modelo</label>
            <input type="text" id="modelo" name="modelo" class="form-control" required value="<?= htmlspecialchars($item['modelo']) ?>" />
        </div>
        <div class="mb-3">
            <label for="time" class="form-label">Time</label>
            <input type="text" id="time" name="time" class="form-control" required value="<?= htmlspecialchars($item['Time']) ?>" />
        </div>
        <div class="mb-3">
            <label for="categoria" class="form-label">Número da Baia</label>
            <select id="baia" name="baia" class="form-select" required>
                <?php
                $categorias = range(1, 13);
                for ($i = 1; $i <= 13; $i++) {
            $selected = (isset($item['baia']) && $item['baia'] == $i) ? 'selected' : '';
            echo "<option value=\"$i\" $selected>$i</option>";
        }
                ?>
            </select>
        </div>


        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        <a href="listar.php" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>
</body>
</html>
