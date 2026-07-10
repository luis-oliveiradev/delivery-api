# Delivery API

API REST desenvolvida em PHP com Slim Framework, autenticacao JWT e CRUD de clientes.

## Tecnologias

- PHP 8+
- Slim Framework 4
- Composer
- JWT
- MySQL
- PDO
- PSR-4 Autoload

## Instalacao

```bash
composer install
```

Copie o arquivo de ambiente:

```bash
copy .env.example .env
```

Preencha as variaveis de banco e JWT no `.env`.

## Banco de dados

A API espera uma tabela `client` com os campos usados pelo repositório:

```sql
CREATE TABLE client (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    url VARCHAR(255) NOT NULL,
    type VARCHAR(100) NOT NULL,
    dbname VARCHAR(100) NOT NULL
);
```

## Executando

```bash
php -S localhost:8000 -t public
```

## Rotas

Rotas publicas:

- `GET /welcome`
- `POST /login`

Rotas protegidas por JWT:

- `GET /clients`
- `GET /clients/{id}`
- `POST /clients`
- `PUT /clients/{id}`
- `DELETE /clients/{id}`

## Login de estudo

```json
{
    "email": "admin@test.com",
    "password": "123"
}
```

Use o token retornado no header:

```text
Authorization: Bearer TOKEN
```

## Proximos passos recomendados

- Criar tabela de usuarios e remover login fixo do codigo.
- Armazenar senhas com `password_hash` e validar com `password_verify`.
- Adicionar testes automatizados para controllers, services e repositories.
- Adicionar migrations para o banco de dados.
- Publicar especificacao OpenAPI/Swagger.
- Dockerizar PHP e MySQL para facilitar execucao local.
