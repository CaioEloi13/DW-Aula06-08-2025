<!-- exercicioB.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exercício B - Tipo de input para data sem hora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-light">
<div class="container">
    <div class="alert alert-success">
        <h4>Resposta do Exercício B:</h4>
        <p>O input correto para receber apenas <strong>data sem hora</strong> é:</p>
        <code>&lt;input type="date"&gt;</code>
        <p>Ele mostra um calendário e retorna no formato YYYY-MM-DD (string).</p>
    </div>

    <h3>Teste aqui:</h3>
    <form>
        <label>Data (sem hora):</label>
        <input type="date" name="data" class="form-control w-50">
        <button type="submit" class="btn btn-primary mt-2">Enviar</button>
    </form>

    <?php if (isset($_GET['data']) && $_GET['data'] !== ''): ?>
        <div class="alert alert-info mt-4">
            <strong>Valor recebido:</strong> <?= htmlspecialchars($_GET['data']) ?><br>
            <strong>Tipo:</strong> <?php var_dump($_GET['data']); ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>