# To-Do List com IA

Projeto desenvolvido para praticar PHP, integração com API e uso de Inteligência Artificial em uma aplicação web simples.

## Sobre o projeto

Este projeto é uma To-Do List com integração de IA. O usuário pode cadastrar tarefas e gerar dicas/sugestões com Inteligência Artificial usando a API do Gemini.

O objetivo principal é praticar conceitos de backend, integração com APIs, organização de projeto e boas práticas para portfólio no GitHub.

Este projeto ainda está em desenvolvimento, mas já possui uma versão básica funcional.

## Funcionalidades

- Cadastro de tarefas
- Exibição das tarefas na tela
- Integração com a API do Gemini
- Geração de dicas com IA com base nas tarefas cadastradas
- Interface simples desenvolvida com HTML e CSS
- Uso de arquivo `.env` para proteger a chave da API

## Tecnologias utilizadas

- PHP
- HTML
- CSS
- Gemini API
- XAMPP
- Git e GitHub

## 📁 Estrutura do projeto

```
TODO-IA/
│
├── includes/
│   └── gemini.php
│
├── .env.example
├── .gitignore
├── index.php
├── style.css
└── README.md
```

## Variáveis de ambiente (Configuração da API)


Este projeto utiliza um arquivo `.env` para armazenar a chave da API do Gemini.

O arquivo `.env` real não deve ser enviado para o GitHub, pois contém informações sensíveis.

Para configurar o projeto, crie um arquivo chamado `.env` na raiz do projeto com base no arquivo `.env.example`.

Exemplo:

```env
GEMINI_API_KEY=sua_chave_aqui


## ⚙️ Como rodar o projeto localmente

### 1. Clone o repositório

```bash
git clone https://github.com/seu-usuario/todo-list-ia-php.git
```

### 2. Mova a pasta para o diretório do XAMPP

Coloque a pasta do projeto dentro de:

```txt
C:\xampp\htdocs
```

Exemplo:

```txt
C:\xampp\htdocs\TODO-IA
```

### 3. Configure o arquivo `.env`

Crie um arquivo chamado `.env` na raiz do projeto e adicione sua chave da API do Gemini:

```env
GEMINI_API_KEY=sua_chave_aqui
```

### 4. Inicie o Apache

Abra o XAMPP Control Panel e inicie o serviço:

```txt
Apache
```

### 5. Acesse o projeto no navegador

Abra o navegador e acesse:

```txt
http://localhost/TODO-IA
```

## Objetivo de aprendizado

Este projeto foi criado com foco em aprendizado e prática dos seguintes conceitos:

- Estrutura básica de uma aplicação PHP
- Manipulação de formulários
- Organização de arquivos em um projeto web
- Integração com API externa
- Uso de Inteligência Artificial em uma aplicação simples
- Proteção de chaves sensíveis com `.env`
- Versionamento de código com Git e GitHub

## Status do projeto

 Projeto em desenvolvimento.

A primeira versão funcional já está pronta, mas novas melhorias ainda podem ser adicionadas.

## Próximas melhorias

- Melhorar a interface visual
- Adicionar salvamento permanente das tarefas
- Criar histórico de respostas geradas pela IA
- Melhorar a organização do código PHP
- Adicionar responsividade para celular
- Criar tela de login
- Separar melhor as responsabilidades do backend
- Adicionar tratamento de erros mais completo


## 👨‍💻 Autor

Desenvolvido por **Matheus Victor Ferreira Borges**.

Projeto criado para fins de estudo, prática e construção de portfólio na área de Backend e Inteligência Artificial.

## 📄 Licença

Este projeto é livre para fins de estudo e aprendizado.
