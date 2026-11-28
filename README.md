# 🏫 SGSchool

Bem-vindo ao **SGSchool**! Este projeto foi desenvolvido por mim durante os meus estudos de programação e desenvolvimento web. A aplicação tem como objetivo apoiar a gestão escolar, reunindo funcionalidades relacionadas com turmas, classes, cursos e salas.

> Projeto desenvolvido para fins de aprendizagem e prática. As funcionalidades podem evoluir à medida que o projeto cresce.

## 📚 Sobre o projeto

O SGSchool é uma aplicação web desenvolvida com Laravel para organizar informações escolares. O projeto também serve para praticar conceitos como rotas, controllers, views, validação de formulários, migrations e operações CRUD — criar, listar, editar e apagar registos.

## 🧰 Tecnologias

- PHP 8.2 ou superior
- Laravel 12
- Composer
- Node.js 22 ou superior e npm
- Git
- Base de dados compatível com a configuração do Laravel, como MySQL ou SQLite

Verifica se as ferramentas estão instaladas:

```bash
php -v
composer --version
node -v
npm -v
git --version
```

## 🚀 Instalação e execução

### 1. Clonar o repositório

Substitui o endereço abaixo pelo link do teu repositório no GitHub:

```bash
git clone <URL_DO_TEU_REPOSITORIO>
cd sgSchool
```

Se a pasta criada pelo `git clone` tiver outro nome, entra nessa pasta antes de continuar.

### 2. Instalar as dependências do PHP

Executa o comando na pasta principal do projeto, onde está o ficheiro `composer.json`:

```bash
composer install
```

### 3. Preparar o ficheiro de ambiente

Cria uma cópia do ficheiro de exemplo e gera a chave da aplicação:

```bash
cp .env.example .env
php artisan key:generate
```

No Windows PowerShell, também podes copiar o ficheiro assim:

```powershell
Copy-Item .env.example .env
```

Abre o `.env` e configura a ligação à base de dados. Por exemplo, para MySQL, verifica estas opções:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sgschool
DB_USERNAME=root
DB_PASSWORD=
```

Cria a base de dados `sgschool` no teu servidor MySQL antes de continuar. Usa as credenciais configuradas no teu computador.

### 4. Criar as tabelas

Com a base de dados configurada e disponível, executa as migrations:

```bash
php artisan migrate
```

### 5. Instalar e iniciar os recursos do front-end

```bash
npm install
npm run dev
```

Mantém este comando em execução enquanto estiveres a desenvolver. Abre outro terminal na pasta do projeto e inicia o Laravel:

```bash
php artisan serve
```

A aplicação ficará disponível em <http://127.0.0.1:8000>.

## 🛠️ Comandos úteis do Laravel

Criar um controller:

```bash
php artisan make:controller NomeController
```

Criar uma view:

```bash
php artisan make:view nome-da-view
```

Ver as rotas disponíveis:

```bash
php artisan route:list
```

## 📦 Preparar os ficheiros para produção

Para compilar os recursos do front-end para produção, executa:

```bash
npm run build
```

## ⬆️ Enviar alterações para o GitHub

Se ainda não inicializaste o Git neste projeto:

```bash
git init
git add .
git commit -m "Início do projeto SGSchool"
git branch -M main
git remote add origin <URL_DO_TEU_REPOSITORIO>
git push -u origin main
```

Nas próximas alterações, podes usar:

```bash
git add .
git commit -m "Descreve a alteração"
git push
```

## 👤 Autor

Desenvolvido por **mim**, como parte dos meus estudos de programação e Laravel.

- GitHub: https://github.com/agostinho-pedro-pw
- Repositório: https://github.com/agostinho-pedro-pw/sgschool-laravel

## 📄 Licença

Este projeto está sob a licença indicada no ficheiro [`LICENSE`](LICENSE). Se o repositório ainda não tiver esse ficheiro, remove esta secção ou adiciona uma licença antes de publicar.
