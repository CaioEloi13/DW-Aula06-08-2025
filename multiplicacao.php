<?php require 'funcoes.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Multiplicação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'index.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <h2 class="text-center mb-4">Multiplicação de 3 números</h2>
            <form method="get">
                <div class="mb-3">
                    <input type="number" name="n1" class="form-control" placeholder="Primeiro número" required step="any">
                </div>
                <div class="mb-3">
                    <input type="number" name="n2" class="form-control" placeholder="Segundo número" required step="any">
                </div>
                <div class="mb-3">
                    <input type="number" name="n3" class="form-control" placeholder="Terceiro número" required step="any">
                </div>
                <button type="submit" class="btn btn-primary w-100">Calcular Multiplicação</button>
            </form>

            <?php if (isset($_GET['n1']) && isset($_GET['n2']) && isset($_GET['n3'])): ?>
                <?php
                $numeros = [$_GET['n1'], $_GET['n2'], $_GET['n3']];
                $resultado = multiplicarVetor($numeros);
                ?>
                <div class="alert alert-success text-center mt-4 p-4">
                    <h3>
                        <?= $numeros[0] ?> × <?= $numeros[1] ?> × <?= $numeros[2] ?> = 
                        <strong><?= number_format($resultado, 2, ',', '.') ?></strong>
                    </h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>