<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cor Recebida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container">
        <h2>Escolha uma cor</h2>
        <form>
            <input type="color" name="cor" class="form-control form-control-color">
            <button type="submit" class="btn btn-primary mt-3">Enviar</button>
        </form>

        <?php if (isset($_GET['cor'])): ?>
            <div class="alert alert-info mt-4">
                <h4>Resultado do var_dump():</h4>
                <pre><?php var_dump($_GET['cor']); ?></pre>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>