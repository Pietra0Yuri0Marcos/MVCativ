<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>Editar Chamado #<?= (int) $chamado['id'] ?></h1>
    <?php require __DIR__ . '/../partials/alertas.php'; ?>
    <form action="?url=chamado/atualizar" method="POST">
        <?= \App\Views\View::csrfField() ?>
        <input
            type="hidden"
            name="id"
            value="<?= (int) $chamado['id'] ?>"
        >
        <p>
            <label>Título:</label><br>
            <input
                type="text"
                name="titulo"
                value="<?= htmlspecialchars($chamado['titulo'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </p>
        <p>
            <label>Descrição:</label><br>
            <textarea name="descricao" required><?= htmlspecialchars($chamado['descricao'], ENT_QUOTES, 'UTF-8') ?></textarea>
        </p>
        <p>
            <label>Prioridade:</label><br>
            <select name="prioridade">
                <option value="Baixa" <?= $chamado['prioridade'] === 'Baixa' ? 'selected' : '' ?>>Baixa</option>
                <option value="Media" <?= $chamado['prioridade'] === 'Media' ? 'selected' : '' ?>>Média</option>
                <option value="Alta" <?= $chamado['prioridade'] === 'Alta' ? 'selected' : '' ?>>Alta</option>
            </select>
        </p>
        <p>
            <label>Status:</label><br>
            <select name="status">
                <option value="Aberto" <?= $chamado['status'] === 'Aberto' ? 'selected' : '' ?>>Aberto</option>
                <option value="Em Andamento" <?= $chamado['status'] === 'Em Andamento' ? 'selected' : '' ?>>Em Andamento</option>
                <option value="Concluido" <?= $chamado['status'] === 'Concluido' ? 'selected' : '' ?>>Concluído</option>
            </select>
        </p>
        <button type="submit">💾 Salvar</button>
        <a href="?url=chamado/index">
            <button type="button">Cancelar</button>
        </a>
    </form>
</body>
</html>