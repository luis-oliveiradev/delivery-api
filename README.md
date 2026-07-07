# Delivery API 🚀

API REST desenvolvida em **PHP utilizando Slim Framework**, com autenticação JWT, arquitetura em camadas e operações CRUD de clientes.

O projeto foi desenvolvido com o objetivo de aplicar conceitos utilizados em aplicações backend reais, como separação de responsabilidades, middlewares, validação de dados e autenticação baseada em tokens.

---

## 🛠️ Tecnologias utilizadas

- PHP 8+
- Slim Framework 4
- Composer
- JWT (JSON Web Token)
- MySQL
- Doctrine DBAL
- PSR-4 Autoload

---

## 📁 Estrutura do projeto

```
Delivery-api
│
├── public/
│   └── index.php
│
├── src/
│   │
│   ├── Controller/
│   │   ├── AuthController.php
│   │   ├── ClientController.php
│   │   └── WebService.php
│   │
│   ├── Service/
│   │
│   ├── Repository/
│   │
│   ├── Middleware/
│   │
│   ├── Validator/
│   │
│   └── Util/
│
├── composer.json
├── composer.lock
└── README.md
```

---

# ⚙️ Instalação

Clone o projeto:

```bash
git clone https://github.com/ktnnls/delivery-api.git
```

Entre na pasta:

```bash
cd delivery-api
```

Instale as dependências:

```bash
composer install
```

---

# ▶️ Executando o projeto

Inicie o servidor PHP:

```bash
php -S localhost:8000 -t public
```

A API estará disponível em:

```
http://localhost:8000
```

---

# 🔐 Autenticação JWT

A API utiliza autenticação baseada em JWT.

## Login

### POST

```
/login
```

Body:

```json
{
    "email": "admin@test.com",
    "password": "123"
}
```

Resposta:

```json
{
    "success": true,
    "token": "jwt_token"
}
```

O token retornado deve ser enviado nas rotas protegidas:

Header:

```
Authorization: Bearer TOKEN
```

---

# 📌 Rotas disponíveis

## Status da API

```
GET /welcome
```

Retorna a confirmação de funcionamento da API.

---

## Clientes

### Listar clientes

```
GET /clients
```

Requer JWT.


### Buscar cliente por ID

```
GET /clients/{id}
```

Requer JWT.


### Criar cliente

```
POST /clients
```

Requer JWT.


### Atualizar cliente

```
PUT /clients/{id}
```

Requer JWT.

---

# 🏗️ Arquitetura

O projeto utiliza uma separação de responsabilidades:

```
Controller
    ↓
Service
    ↓
Repository
    ↓
Database
```

### Controller

Responsável por receber as requisições HTTP e retornar respostas.

### Service

Contém as regras de negócio da aplicação.

### Repository

Responsável pelo acesso e manipulação dos dados.

### Middleware

Responsável por funcionalidades intermediárias, como autenticação JWT.

---

# 📚 Conceitos aplicados

- API REST
- Autenticação JWT
- Middleware
- Arquitetura em camadas
- PSR-4 Autoload
- Separação de responsabilidades
- Validação de dados
- CRUD

---

# 🚀 Próximas melhorias

- [ ] Implementar usuários no banco de dados
- [ ] Criptografia de senha com password_hash
- [ ] Configuração via arquivo `.env`
- [ ] Documentação Swagger/OpenAPI
- [ ] Testes automatizados
- [ ] Docker
- [ ] Deploy em ambiente cloud

---

Desenvolvido por **Luis Oliveira** 🚀
