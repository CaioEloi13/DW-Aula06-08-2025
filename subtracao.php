<?php require 'funcoes.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Subtração</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'index.php'; ?>
<div class="container py-5">
    <h2>Subtração</h2>
    <form>
        <input type="number" name="n1" class="form-control mb-2" placeholder="Número 1" required>
        <input type="number" name="n2" class="form-control mb-3" placeholder="Número 2" required>
        <button type="submit" class="btn btn-primary">Calcular</button>
    </form>

    <?php if (isset($_GET['n1']) && isset($_GET['n2'])): ?>
        <?php $resultado = subtrair($_GET['n1'], $_GET['n2']); ?>
        <div class="alert alert-success mt-4">
            <h4><?= $_GET['n1'] ?> - <?= $_GET['n2'] ?> = <?= $resultado ?></h4>
        </div>
    <?php endif; ?>
</div>
</body>
</html>