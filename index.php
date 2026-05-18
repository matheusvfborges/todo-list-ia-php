<?php
session_start();
require_once __DIR__ . '/includes/gemini.php';
$env = parse_ini_file('.env');
$apiKey = $env['GEMINI_API_KEY'] ?? null;

if (!isset($_SESSION['tarefas'])) {
    $_SESSION['tarefas'] = [];
}
if (isset($_POST['tarefa'])) {  
    $novaTarefa = trim($_POST['tarefa']);

    if ($novaTarefa !== '') {
        $_SESSION['tarefas'][] = [
    'texto' => $novaTarefa,
    'concluida' => false
    ];
    }
}
if (isset($_GET['concluir'])) {

    $index = $_GET['concluir'];

    $_SESSION['tarefas'][$index]['concluida'] =
        !$_SESSION['tarefas'][$index]['concluida'];
}
if (isset($_GET['excluir'])) {

    $index = $_GET['excluir'];

    unset($_SESSION['tarefas'][$index]);

    $_SESSION['tarefas'] = array_values($_SESSION['tarefas']);

    header("Location: index.php");
    exit;
}
if (isset($_POST['gerar_ia'])) {

    if (!empty($_SESSION['tarefas'])) {
        $sugestaoIA = gerarSugestaoIA($_SESSION['tarefas'], $apiKey);
    } else {
        $sugestaoIA = "Adicione tarefas antes de pedir sugestões.";
    }
}
$sugestaoIA = "";

if (isset($_POST['gerar_ia'])) {

    if (!empty($_SESSION['tarefas'])) {
        $sugestaoIA = gerarSugestaoIA($_SESSION['tarefas'], $apiKey);
    } else {
        $sugestaoIA = "Adicione tarefas antes de pedir sugestões.";
    }
}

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
                        <form method="GET" class="form-check">
                            <input type="hidden" name="concluir" value="<?= $index ?>">

                            <input 
                                type="checkbox" 
                                onchange="this.form.submit()"
                                <?= $tarefa['concluida'] ? 'checked' : '' ?>
                            >
                        </form>
                        <span class="<?= $tarefa['concluida'] ? 'concluida' : '' ?>">
                            <?= htmlspecialchars($tarefa['texto']) ?>
                        </span>
                        <a href="?excluir=<?= $index ?>" class="btn-excluir"> 🗑
                        </a>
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
            <button type="submit" name="gerar_ia" class="btn-ia">
                Gerar sugestões IA
            </button>
        </form>
    </aside>

</div>

</body>
</html>