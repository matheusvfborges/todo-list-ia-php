<?php
session_start();
require_once __DIR__ . '/includes/gemini.php';

$_SESSION['tarefas'] ??= [];
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$csrfToken = $_SESSION['csrf_token'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($csrfToken, $token)) {
        http_response_code(403);
        exit('Formulário inválido. Recarregue a página e tente novamente.');
    }

    $tarefa = $_POST['tarefa'] ?? null;
    $concluir = filter_input(INPUT_POST, 'concluir', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0],
    ]);
    $excluir = filter_input(INPUT_POST, 'excluir', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0],
    ]);

    if (is_string($tarefa) && trim($tarefa) !== '') {
        $_SESSION['tarefas'][] = ['texto' => trim($tarefa), 'concluida' => false];
    } elseif (is_int($concluir) && isset($_SESSION['tarefas'][$concluir])) {
        $_SESSION['tarefas'][$concluir]['concluida'] =
            !$_SESSION['tarefas'][$concluir]['concluida'];
    } elseif (is_int($excluir) && isset($_SESSION['tarefas'][$excluir])) {
        unset($_SESSION['tarefas'][$excluir]);
    } elseif (isset($_POST['gerar_ia'])) {
        $_SESSION['sugestao_ia'] = $_SESSION['tarefas'] === []
            ? 'Adicione tarefas antes de pedir sugestões.'
            : gerarSugestaoIA($_SESSION['tarefas']);
    }

    header('Location: index.php', true, 303);
    exit;
}

$sugestaoIA = $_SESSION['sugestao_ia'] ?? '';
unset($_SESSION['sugestao_ia']);
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>To-Do List com IA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app">

    <main class="tarefas">
        <h1>Minha To-Do List</h1>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
            <input type="text" name="tarefa" placeholder="Digite uma tarefa..." required>
            <!-- From Uiverse.io by njesenberger -->
            <button type="submit" class="button">
            <div class="button-top">ADICIONAR</div>
            <div class="button-bottom"></div>
            <div class="button-base"></div>
            </button>
        </form>

        <Div>
            <ul>

                <?php foreach ($_SESSION['tarefas'] as $index => $tarefa): ?>

                    <li>
                        <form method="POST" class="form-check">
                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                            <input type="hidden" name="concluir" value="<?= $index ?>">

                            <input
                                type="checkbox"
                                aria-label="Alternar conclusão da tarefa"
                                onchange="this.form.submit()"
                                <?= $tarefa['concluida'] ? 'checked' : '' ?>
                            >
                        </form>
                        <span class="<?= $tarefa['concluida'] ? 'concluida' : '' ?>">
                            <?= htmlspecialchars($tarefa['texto']) ?>
                        </span>
                        <form method="POST" class="form-excluir">
                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                            <button type="submit" name="excluir" value="<?= $index ?>" class="btn-excluir" aria-label="Excluir tarefa">🗑</button>
                        </form>
                    </li>

                <?php endforeach; ?>

            </ul>
        </Div>

    </main>

    <aside class="ia">
        <h2>Sugestões da IA</h2>
       <div class="ia-card">
            <?php if (!empty($sugestaoIA)): ?>
                <p><?= nl2br(htmlspecialchars($sugestaoIA)) ?></p>
            <?php else: ?>
                <p class="ia-placeholder">
                    Clique em gerar resposta para obter dicas.
                </p>
            <?php endif; ?>
        </div>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
            <button type="submit" name="gerar_ia" class="btn-ia">
                Gerar sugestões IA
            </button>
        </form>
    </aside>

</div>

</body>
</html>
