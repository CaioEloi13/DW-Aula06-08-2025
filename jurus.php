<?php require 'funcoes.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Juros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'index.php'; ?>
<div class="container py-5">
    <h2>Juros Simples e Compostos</h2>
    <form>
        <input type="number" name="capital" class="form-control mb-2" placeholder="Capital" required>
        <input type="number" name="taxa" class="form-control mb-2" placeholder="Taxa (%)" required>
        <input type="number" name="tempo" class="form-control mb-3" placeholder="Tempo" required>
        <button type="submit" class="btn btn-primary">Calcular</button>
    </form>

    <?php if (isset($_GET['capital'])): ?>
        <?php
        $c = $_GET['capital'];
        $t = $_GET['taxa'];
        $p = $_GET['tempo'];
        $simples = calcularJurosSimples($c, $t, $p);
        $composto = calcularJurosCompostos($c, $t, $p);
        ?>
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5>Juros Simples</h5>
                        <h3>R$ <?= number_format($simples, 2, ',', '.') ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5>Juros Compostos</h5>
                        <h3>R$ <?= number_format($composto, 2, ',', '.') ?></h3>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>