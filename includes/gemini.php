<?php

$env = parse_ini_file('.env');
$apiKey = $env['GEMINI_API_KEY'] ?? null;

function gerarSugestaoIA($tarefas, $apiKey)
{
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

    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

    $dados = [
        "contents" => [
            [
                "parts" => [
                    [
                        "text" => $prompt
                    ]
                ]
            ]
        ]
    ];

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dados));

    $resposta = curl_exec($ch);

    curl_close($ch);

    $resultado = json_decode($resposta, true);

    return $resultado['candidates'][0]['content']['parts'][0]['text'] 
        ?? "Não foi possível gerar sugestões no momento.";
}
if (!$apiKey) {
    die("Erro: chave da API não encontrada.");
}
?>  