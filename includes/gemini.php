<?php

function gerarSugestaoIA(array $tarefas): string
{
    $apiKey = trim(getenv('GEMINI_API_KEY') ?: '');
    if ($apiKey === '') {
        return 'Configure a variável de ambiente GEMINI_API_KEY para gerar sugestões.';
    }

    if (!extension_loaded('curl')) {
        return 'Ative a extensão cURL do PHP para gerar sugestões.';
    }

    $listaTexto = "";

    foreach ($tarefas as $tarefa) {

        $status = $tarefa['concluida']
            ? 'Concluída'
            : 'Pendente';

        $listaTexto .= "- {$tarefa['texto']} ({$status})\n";
    }

    $prompt = "
Você é um assistente de produtividade.

Analise esta lista de tarefas e:
- diga prioridades;
- sugira ordem ideal;
- identifique excessos;
- dê dicas rápidas de como executar cada tarefa;
- sem saudações, apenas resposta curta e direta;
- Linguagem natural de texto sem ** ou * ou ##;

Tarefas:
{$listaTexto}
";

    $modelo = getenv('GEMINI_MODEL') ?: 'gemini-3.5-flash-lite';
    $url = 'https://generativelanguage.googleapis.com/v1beta/interactions';
    $dados = json_encode([
        'model' => $modelo,
        'input' => $prompt,
        'store' => false,
    ], JSON_INVALID_UTF8_SUBSTITUTE);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Api-Revision: 2026-05-20',
            'x-goog-api-key: ' . $apiKey,
        ],
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $dados,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 20,
    ]);

    $resposta = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($resposta === false) {
        return 'Não foi possível conectar ao Gemini. Tente novamente.';
    }
    if ($status === 429) {
        return 'A API do Gemini atingiu o limite de uso. Tente novamente mais tarde.';
    }
    if ($status < 200 || $status >= 300) {
        return "O Gemini retornou um erro (HTTP {$status}). Confira a configuração da API.";
    }

    $resultado = json_decode($resposta, true);
    $partes = [];
    foreach ($resultado['steps'] ?? [] as $etapa) {
        if (($etapa['type'] ?? '') !== 'model_output') {
            continue;
        }
        foreach ($etapa['content'] ?? [] as $conteudo) {
            if (($conteudo['type'] ?? '') === 'text' && is_string($conteudo['text'] ?? null)) {
                $partes[] = $conteudo['text'];
            }
        }
    }

    $texto = trim(implode("\n", $partes));
    return $texto !== '' ? $texto : 'O Gemini não retornou uma sugestão de texto.';
}
