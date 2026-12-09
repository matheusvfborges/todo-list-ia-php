# To-Do List com IA

Projeto de portfólio em PHP que permite cadastrar, concluir e excluir tarefas. A integração com a API do Gemini sugere prioridades e uma ordem de execução com base na lista.

## Como rodar localmente

Requisitos para executar a lista: PHP 8.0 ou superior. Para gerar sugestões, ative também a extensão cURL do PHP e configure uma chave da API do Gemini. A lista funciona sem chave.

```bash
git clone https://github.com/matheusvfborges/todo-list-ia-php.git
cd todo-list-ia-php
php -S 127.0.0.1:8000
```

Abra [http://127.0.0.1:8000](http://127.0.0.1:8000). No Windows com XAMPP, se `php` estiver fora do PATH, execute `C:\xampp\php\php.exe -S 127.0.0.1:8000` no PowerShell, dentro da pasta do projeto.

## Como ativar as sugestões

Defina `GEMINI_API_KEY` no terminal e inicie o servidor PHP no mesmo terminal. Se o servidor já estiver rodando, reinicie-o após configurar a variável.

**PowerShell**

```powershell
$env:GEMINI_API_KEY = "sua_chave_aqui"
C:\xampp\php\php.exe -S 127.0.0.1:8000
```

**Linux ou macOS**

```bash
export GEMINI_API_KEY="sua_chave_aqui"
php -S 127.0.0.1:8000
```

O modelo padrão é `gemini-3.5-flash-lite`. A variável opcional `GEMINI_MODEL` permite usar outro modelo disponível no seu projeto. Se você usava um arquivo `.env` na versão anterior, transfira a configuração para a variável de ambiente e guarde o arquivo fora da pasta servida. Mantenha a chave fora do Git.

## Como funciona

- `index.php` recebe as ações e renderiza a interface.
- `includes/gemini.php` envia as tarefas ao Gemini e trata falhas da API.
- `style.css` define a aparência da aplicação.

As tarefas ficam na sessão PHP do navegador. As sugestões são geradas sob demanda e o texto das tarefas é enviado ao Gemini quando você clica em **Gerar sugestões IA**.

Desenvolvido por Matheus Victor Ferreira Borges para praticar PHP, formulários, sessões e integração com APIs.

## Próximas melhorias

- Persistir as tarefas fora da sessão.
- Adicionar histórico de sugestões e melhorar a experiência no celular.

## Licença

Este projeto é livre para fins de estudo e aprendizado.
