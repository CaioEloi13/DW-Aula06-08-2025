<?php
$tema = $_GET['tema'] ?? 'claro';
$bg = $tema === 'escuro' ? 'bg-dark text-white' : 'bg-light text-dark';
?>
<!DOCTYPE html>
<html lang="pt-BR" class="<?= $bg ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { min-height: 100vh; }</style>
</head>
<body class="p-5">
    <div class="container">
        <h2>Escolha o tema</h2>
        <form>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="tema" value="claro" id="claro" <?= $tema==='claro'?'checked':'' ?>>
                <label class="form-check-label" for="claro">Tema Claro</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="tema" value="escuro" id="escuro" <?= $tema==='escuro'?'checked':'' ?>>
                <label class="form-check-label" for="escuro">Tema Escuro</label>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Aplicar</button>
        </form>
    </div>
</body>
</html>