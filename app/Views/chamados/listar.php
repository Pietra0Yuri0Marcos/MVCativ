<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if($message): ?>
        <p style="color: green; font-weight:bold;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <a href="?url=chamado/criar">➕ Novo Chamado</a>
    <ul>
        <?php foreach($chamado as $c): ?>
            <li>
                <strong>#<?= $c['id'] ?> - <?= htmlspecialchars($c['titulo']) ?></strong>
                [<?= $c['prioridade'] ?> | <?= $c['status'] ?>]
                <form action="?url=chamado/excluir" method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button type="submit">🗑️ Excluir</button>
                </form>
            </li>
            <?php endforeach; ?>
    </ul>
</body>
</html>