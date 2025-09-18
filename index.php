<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include("conexao.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Almoxarifado de TI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
    <div class="container mt-3 d-flex justify-content-end">
        <a href="logout.php" class="btn btn-danger btn-sm">Sair</a>
    </div>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Cadastro de Itens - Almoxarifado TI</h2>
        <form action="cadastrar.php" method="post" id="formItem" class="shadow p-4 rounded bg-white">

            <div class="mb-3">
                <label for="nome" class="form-label">Nome do Item</label>
                <input type="text" name="nome" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="quantidade" class="form-label">Quantidade</label>
                <input type="number" name="quantidade" class="form-control" required>
           

            <div class="mb-3">
                <label for="categoria" class="form-label">Categoria</label>
                <select name="categoria" class="form-select" required>
                    <option>Periféricos</option>
                    <option>Redes</option>
                    <option>Hardware</option>
                    <option>Outros</option>
                </select>
            </div>

            <!-- Novo campo: Marca -->
            <div class="mb-3">
                <label for="marca" class="form-label">Marca</label>
                <input type="text" name="marca" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="marca" class="form-label">Time</label>
                <input type="text" name="Time" class="form-control" required>
            </div>
            <div class="mb-3">
    <label for="baia" class="form-label">Numero da Baia</label>
    <select name="baia" id="baia" class="form-select" required>
        <?php
        for ($i = 1; $i <= 13; $i++) {
            $selected = (isset($item['baia']) && $item['baia'] == $i) ? 'selected' : '';
            echo "<option value=\"$i\" $selected>$i</option>";
        }
        ?>
    </select>
</div>

            
             <div class="mb-3">
                <label for="marca" class="form-label">Modelo</label>
                <input type="text" name="modelo" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
        </form>

        <div class="text-center mt-4">
            <a href="listar.php" class="btn btn-success">Ver Itens Cadastrados</a>
            
        </div>
        
    </div>
</body>
</html>
