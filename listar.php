<?php
include("conexao.php");

// Verifica se veio busca via GET
$busca = isset($_GET['busca']) ? $conn->real_escape_string($_GET['busca']) : '';

// Monta a query com filtro se houver busca
$sql = "SELECT * FROM itens";
if ($busca !== '') {
    $sql .= " WHERE Time LIKE '%$busca%'";
}
$sql .= " ORDER BY id ASC";  // ordem crescente pelo id

$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Itens Cadastrados</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script>
function confirmarExclusao(id, nome, quantidade, categoria) {
    const mensagem = `Deseja realmente excluir este item?\n\n` +
                     `ID: ${id}\n` +
                     `Nome: ${nome}\n` +
                     `Quantidade: ${quantidade}\n` +
                     `Categoria: ${categoria}\n`;
                     `Time: ${Time}\n`;
                     `Baia: ${baia}\n`;
                     `Modelo: ${modelo}`;
    return confirm(mensagem);
}
</script>

</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Itens no Almoxarifado</h2>

        <a href="index.php" class="btn btn-secondary mb-3">Voltar</a>

        <!-- Formulário de busca -->
        <form method="GET" class="d-flex mb-3" role="search">
            <input type="text" name="busca" class="form-control me-2" placeholder="Buscar por time" value="<?= htmlspecialchars($busca) ?>">
            <button type="submit" class="btn btn-outline-primary">Buscar</button>
            <a href="listar.php" class="btn btn-outline-secondary ms-2">Limpar</a>
            
        </form>

       <table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nº</th> <!-- NOVO -->
            <th>ID</th>
            <th>Nome</th>
            <th>Quantidade</th>
            <th>Categoria</th>
            <th>Marca</th>
            <th>Time</th>
            <th>Nº BAIA</th>
            <th>Modelo</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        if($resultado->num_rows > 0): 
            $n = 1;  // INÍCIO DA SEQUÊNCIA
            while($item = $resultado->fetch_assoc()): 
        ?>
        <tr>
           <td><?= $n++ ?></td> <!-- MOSTRA O SEQUENCIAL -->
    <td><?= $item['id'] ?></td>
    <td><?= htmlspecialchars($item['nome']) ?></td>
    <td><?= $item['quantidade'] ?></td>
    <td><?= htmlspecialchars($item['categoria']) ?></td>
    <td><?= htmlspecialchars($item['marca']) ?></td>
    <td><?= htmlspecialchars($item['Time'] ?? '') ?></td>
    <td><?= $item['baia'] ?></td>
    <td><?= htmlspecialchars($item['modelo']) ?></td> 

<td>
     <a href="editar.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
     <a href="exportar_excel.php" class="btn btn-success mb-3">
    📥 Exportar para Excel
</a>
    <a href="excluir.php?id=<?= $item['id'] ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirmarExclusao(
       '<?= $item['id'] ?>',
       '<?= addslashes($item['nome']) ?>',
       '<?= $item['quantidade'] ?>',
       '<?= addslashes($item['categoria']) ?>',
       '<?= addslashes($item['time'] ?? '') ?>',
       '<?= addslashes($item['modelo'] ?? '') ?>',
       '<?= addslashes($item['baia'] ?? '') ?>'
   );">
       Excluir
    </a>
</td>

        <?php 
            endwhile; 
        else: 
        ?>
            <tr><td colspan="7" class="text-center">Nenhum item encontrado.</td></tr> <!-- colspan ajustado para 7 -->
        <?php endif; ?>
    </tbody>
</table>
    </div>
</body>
</html>
