# 🏫 SGSchool — Sistema de Gestão Escolar

O **SGSchool** é uma aplicação web de gestão escolar desenvolvida com **Laravel**, com o objetivo de facilitar a organização e administração de informações de uma instituição de ensino.

O projeto procura centralizar diferentes processos escolares numa única plataforma, proporcionando uma gestão mais organizada, prática e eficiente.

---

## 📖 Sobre o projeto

O SGSchool nasceu como um projeto de aprendizagem e desenvolvimento web, tendo evoluído para uma aplicação com funcionalidades direcionadas à gestão escolar.

A plataforma permite organizar informações relacionadas com cursos, classes, turmas, salas, alunos, inscrições e matrículas.

Além do desenvolvimento de funcionalidades, o projeto também representa uma oportunidade para aplicar boas práticas de programação, arquitetura MVC e organização de aplicações web com Laravel.

## ✨ Funcionalidades

Entre as principais funcionalidades desenvolvidas e em desenvolvimento, destacam-se:

- 📚 **Gestão de cursos:** criação, consulta, edição e remoção de cursos.
- 🏫 **Gestão de classes:** organização dos níveis de ensino.
- 👨‍🏫 **Gestão de turmas:** administração das turmas disponíveis.
- 🚪 **Gestão de salas:** organização das salas de aula.
- 👨‍🎓 **Gestão de alunos:** registo e consulta de informações dos estudantes.
- 📝 **Gestão de inscrições:** acompanhamento dos pedidos de inscrição.
- 📋 **Gestão de matrículas:** organização e acompanhamento das matrículas.
- 📄 **Recibos:** geração e disponibilização de comprovativos em PDF.
- 🔎 **Filtros e pesquisas:** facilitação da consulta de registos.

_Nota: as funcionalidades continuam a evoluir durante o desenvolvimento do projeto._

## 🛠️ Tecnologias utilizadas

O projeto utiliza as seguintes tecnologias:

| Tecnologia    | Finalidade                           |
| ------------- | ------------------------------------ |
| PHP 8.3+      | Linguagem de programação             |
| Laravel 13    | Framework backend                    |
| MySQL         | Gestão da base de dados              |
| HTML5         | Estrutura das páginas                |
| CSS3          | Estilização das interfaces           |
| JavaScript    | Interatividade                       |
| Bootstrap     | Construção de interfaces responsivas |
| Composer      | Gestão de dependências PHP           |
| Node.js e npm | Gestão dos recursos frontend         |
| Git e GitHub  | Controlo de versões                  |

## ⚙️ Requisitos

Antes de instalar o projeto, certifica-te de que tens as seguintes ferramentas instaladas:

- PHP 8.3 ou superior.
- Composer.
- Laravel 13.
- Node.js e npm.
- MySQL ou outra base de dados compatível.
- Git.

Para verificar as versões instaladas, executa:

```bash
php -v
composer --version
node -v
npm -v
git --version
```

## 🚀 Instalação e configuração

Segue os passos abaixo para executar o SGSchool no teu ambiente local.

### 1. Clonar o repositório

```bash
git clone https://github.com/agostinho-pedro-pw/sgschool-laravel.git
```

Entra na pasta do projeto:

```bash
cd sgschool-laravel
```

### 2. Instalar as dependências

Instala as dependências PHP:

```bash
composer install
```

Instala as dependências frontend:

```bash
npm install
```

### 3. Configurar o ambiente

Cria o ficheiro `.env` a partir do exemplo:

```bash
cp .env.example .env
```

No Windows PowerShell, podes utilizar:

```powershell
Copy-Item .env.example .env
```

Gera a chave da aplicação:

```bash
php artisan key:generate
```

### 4. Configurar a base de dados

Abre o ficheiro `.env` e configura os dados da tua base de dados.

Exemplo utilizando MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sgschool
DB_USERNAME=root
DB_PASSWORD=
```

Cria uma base de dados com o nome `sgschool` no teu servidor MySQL.

### 5. Executar as migrations

Depois de configurar a ligação à base de dados, executa:

```bash
php artisan migrate
```

### 6. Iniciar o projeto

Num terminal, inicia os recursos frontend:

```bash
npm run dev
```

Noutro terminal, inicia o servidor Laravel:

```bash
php artisan serve
```

A aplicação estará disponível em:

http://127.0.0.1:8000

---

## 🧑‍💻 Comandos úteis

Alguns comandos que podem facilitar o desenvolvimento:

**Criar um controller:**

```bash
php artisan make:controller NomeController
```

**Criar um model com migration:**

```bash
php artisan make:model NomeModel -m
```

**Criar uma migration:**

```bash
php artisan make:migration nome_da_migration
```

**Criar um middleware:**

```bash
php artisan make:middleware NomeMiddleware
```

**Visualizar as rotas:**

```bash
php artisan route:list
```

**Limpar as caches da aplicação:**

```bash
php artisan optimize:clear
```

**Compilar os recursos frontend para produção:**

```bash
npm run build
```

## 🌿 Controlo de versões

O projeto utiliza Git para acompanhar as alterações e organizar o desenvolvimento através de branches.

Para registar novas alterações:

```bash
git add .
git commit -m "feat: descrição da funcionalidade"
git push
```

Exemplos de mensagens de commit:

```bash
git commit -m "feat: adicionar gestão de matrículas"
git commit -m "fix: corrigir validação de inscrições"
git commit -m "style: melhorar interface do dashboard"
git commit -m "refactor: organizar controllers"
```

## 🎯 Objetivos do projeto

O desenvolvimento do SGSchool tem como principais objetivos:

- Desenvolver uma solução prática para gestão escolar.
- Melhorar a organização dos processos administrativos.
- Aplicar os conhecimentos de PHP e Laravel.
- Consolidar conceitos de arquitetura MVC.
- Desenvolver interfaces intuitivas e responsivas.
- Evoluir continuamente a estrutura e as funcionalidades da aplicação.

## 👨‍💻 Autor

Projeto desenvolvido por **Agostinho Pedro**, no âmbito da aprendizagem e evolução na área de programação e desenvolvimento web.

- **GitHub:** https://github.com/agostinho-pedro-pw
- **Repositório:** https://github.com/agostinho-pedro-pw/sgschool-laravel

## 📄 Licença

Este projeto encontra-se sob a licença definida no ficheiro `LICENSE`, caso esteja disponível no repositório.
