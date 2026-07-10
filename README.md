# Delivery API

API REST desenvolvida em PHP utilizando Slim Framework 4, com autenticação via JWT, gerenciamento de usuários e CRUD de clientes.

O projeto tem como objetivo aplicar conceitos de desenvolvimento backend, incluindo arquitetura em camadas, autenticação segura, acesso a banco de dados e organização seguindo padrões do ecossistema PHP.

## Tecnologias

* PHP 8+
* Slim Framework 4
* Composer
* JWT (JSON Web Token)
* MySQL
* PDO
* PSR-4 Autoload

## Funcionalidades

* Autenticação de usuários com JWT
* Controle de acesso através de tokens
* CRUD completo de clientes
* Separação entre controllers, services e repositories
* Persistência de dados utilizando MySQL

## Instalação

Clone o repositório:

```bash
git clone https://github.com/ktnnls/delivery-api.git
```

Acesse o diretório do projeto:

```bash
cd delivery-api
```

Instale as dependências:

```bash
composer install
```

Copie o arquivo de ambiente:

```bash
copy .env.example .env
```

Configure as variáveis do banco de dados e JWT no arquivo `.env`.

## Banco de dados

A API utiliza MySQL.

Exemplo de tabela de clientes:

```sql
CREATE TABLE client (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    url VARCHAR(255) NOT NULL,
    type VARCHAR(100) NOT NULL,
    dbname VARCHAR(100) NOT NULL
);
```

## Executando o projeto

Inicie o servidor local:

```bash
php -S localhost:8000 -t public
```

A API estará disponível em:

```
http://localhost:8000
```

## Rotas

### Rotas públicas

| Método | Rota       | Descrição                       |
| ------ | ---------- | ------------------------------- |
| GET    | `/welcome` | Retorna mensagem inicial da API |
| POST   | `/login`   | Realiza autenticação do usuário |

### Rotas protegidas por JWT

| Método | Rota            | Descrição            |
| ------ | --------------- | -------------------- |
| GET    | `/clients`      | Lista clientes       |
| GET    | `/clients/{id}` | Busca cliente por ID |
| POST   | `/clients`      | Cria um cliente      |
| PUT    | `/clients/{id}` | Atualiza um cliente  |
| DELETE | `/clients/{id}` | Remove um cliente    |

## Autenticação

Para acessar as rotas protegidas, primeiro realize o login:

```json
{
    "email": "admin@test.com",
    "password": "123"
}
```

A API retornará um token JWT.

Utilize o token nas próximas requisições através do header:

```
Authorization: Bearer TOKEN
```

## Estrutura do projeto

```
src/
├── Controllers/
├── Services/
├── Repositories/
├── Models/
└── Middleware/

public/
└── index.php
```

## Melhorias futuras

* Implementar documentação da API utilizando OpenAPI/Swagger
* Adicionar testes automatizados
* Criar migrations para gerenciamento do banco de dados
* Dockerizar PHP e MySQL para facilitar execução local
* Implementar validações mais completas nas entradas da API

## Objetivo do projeto

Projeto desenvolvido para praticar desenvolvimento backend com PHP, aplicando conceitos de APIs REST, autenticação JWT, banco de dados relacional e boas práticas de organização de código.
