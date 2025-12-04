<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data de Aniversário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container">
        <h2>Qual sua data de aniversário?</h2>
        <form>
            <input type="date" name="aniversario" class="form-control w-50">
            <button type="submit" class="btn btn-primary mt-3">Enviar</button>
        </form>

        <?php if (isset($_GET['aniversario'])): ?>
            <div class="alert alert-info mt-4">
                <h4>var_dump da data:</h4>
                <pre><?php var_dump($_GET['aniversario']); ?></pre>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>