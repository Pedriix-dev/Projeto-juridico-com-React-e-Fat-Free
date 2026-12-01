# ⚖️ Projeto Jurídico — React + Fat-Free

Sistema web para escritórios de advocacia, com **front-end em React** e **API REST em PHP com o Fat-Free Framework**. O sistema permite gerenciar clientes, advogados, processos e audiências, com login por token.

Projeto feito em dupla, na disciplina de desenvolvimento de APIs do curso de Análise e Desenvolvimento de Sistemas do UniSALESIANO (Araçatuba/SP).

## 🛠️ Tecnologias

**Back-end:** PHP · Fat-Free Framework · PDO · MySQL · Composer
**Front-end:** React 18 · React Router · Vite

## ✨ Funcionalidades

- **Cadastro e login de usuários** com senha criptografada (`password_hash` / `password_verify`)
- **Autenticação por token:** o login gera um token aleatório, que o front envia no cabeçalho `Authorization: Bearer`. As rotas protegidas recusam a requisição (401) se o token for inválido
- **CRUD completo** de Clientes, Advogados, Processos e Audiências
- **Arquitetura em camadas** no back-end: Controllers, DAO (acesso ao banco) e Models
- Respostas da API sempre em **JSON**

## 🗂️ Banco de dados

| Tabela | Relacionamento |
|---|---|
| clientes | 1:N com processos |
| advogados | **1:1** com usuarios · **N:N** com processos |
| usuarios | **1:1** com advogados (login) |
| processos | 1:N com audiencias · N:N com advogados |
| processo_advogado | Tabela intermediária do N:N |
| audiencias | Pertence a um processo |

O script completo, com dados de exemplo, está em `Back-End/banco.sql`.

## 🔌 Rotas da API

| Método | Rota | Descrição |
|---|---|---|
| POST | `/login` | Faz login e devolve o token |
| POST | `/cadastro` | Cadastra um novo usuário |
| POST | `/logout` | Invalida o token |
| GET / POST | `/clientes` | Lista / cadastra clientes |
| PUT / DELETE | `/clientes/{id}` | Altera / exclui cliente |
| GET / POST | `/advogados` | Lista / cadastra advogados |
| PUT / DELETE | `/advogados/{id}` | Altera / exclui advogado |
| GET / POST | `/processos` | Lista / cadastra processos |
| PUT / DELETE | `/processos/{id}` | Altera / exclui processo |
| GET / POST | `/audiencias` | Lista / cadastra audiências |
| PUT / DELETE | `/audiencias/{id}` | Altera / exclui audiência |

Só as rotas de login, cadastro e logout funcionam sem token.

## 🚀 Como rodar o projeto

**Pré-requisitos:** XAMPP (Apache + MySQL), Composer e Node.js.

**1. Banco de dados**

No MySQL, rode o script `Back-End/banco.sql`. Ele cria o banco `juridico` com dados de exemplo.
Usuário de teste: `admin@juridico.com` · senha `123456`

**2. Back-end**

Coloque a pasta do projeto dentro do `htdocs` do XAMPP, com o nome `ProjetoJuridico`. Depois:
```bash
cd Back-End
composer install
```
Copie o arquivo `env.example.php` para `env.php` e preencha os dados do seu MySQL.

**3. Front-end**
```bash
cd Front-End
npm install
npm run dev
```
Depois acesse http://localhost:5173

O Vite redireciona as chamadas `/api` para o back-end no XAMPP. Se a pasta tiver outro nome no `htdocs`, ajuste a constante `BACKEND` no arquivo `Front-End/vite.config.js`.

## 👨‍💻 Autor

**Pedro Henrique Pinhata**
[LinkedIn](https://www.linkedin.com/in/pedro-pinhata-590207376) · [GitHub](https://github.com/Pedriix-dev)
