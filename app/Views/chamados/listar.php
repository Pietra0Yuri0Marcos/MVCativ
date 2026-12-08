<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Chamados</title>
</head>
<body>
    <h1>Chamados Técnicos</h1>

    <h2>Filtrar Chamados</h2>

    <a href="?url=chamado/index">Todos</a> |
    <a href="?url=chamado/filtrar/Aberto">Abertos</a> |
    <a href="?url=chamado/filtrar/Em%20Andamento">Em Andamento</a> |
    <a href="?url=chamado/filtrar/Concluido">Concluídos</a>

    <?php require __DIR__ . '/../partials/alertas.php'; ?>
    <a href="?url=chamado/criar">➕ Novo Chamado</a>
    <ul>
        <?php foreach ($chamados as $c): ?>
            <li>
                <strong>
                    #<?= (int) $c['id'] ?> -
                    <?= htmlspecialchars($c['titulo'], ENT_QUOTES, 'UTF-8') ?>
                </strong>
                [
                    <?= htmlspecialchars($c['prioridade'], ENT_QUOTES, 'UTF-8') ?>
                    |
                    <?= htmlspecialchars($c['status'], ENT_QUOTES, 'UTF-8') ?>
                ]
                <a href="?url=chamado/editar/<?= (int) $c['id'] ?>">
    <button type="button">✏️ Editar</button>
</a>
                <form
                    action="?url=chamado/excluir"
                    method="post"
                    style="display:inline;"
                >
                <?= \App\Views\View::csrfField() ?>
                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $c['id'] ?>"
                    >
                    <button type="submit">🗑️ Excluir</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>