# Api de Gerenciamento de Produtos Eletrônicos

Esta é uma API REST desenvolvida em **Laravel 11** para o gerenciamento de inventário de produtos eletrônicos. O projeto utiliza **PostgreSQL** como banco de dados e **Docker (Laravel Sail)** para o ambiente de desenvolvimento.

## Tecnologias Utilizadas
* **PHP 8.3**
* **Framework Laravel 11**
* **Banco de dados:** PostgreSQL
* **Ambiente:** Laravel Sail (Docker)
* **Padronização:** API Resources e Form Requests para validação.

## Como rodar o projeto

Observação: Esse código foi baseado em Laravel Sail, portanto se você usa Windows, deverá fazer o download do subsistema Linux (WSL2) para que tudo ocorra normalmente.

Siga os passos abaixo para rodar:
1. **Clonar o repositório:**
    ```bash
    git clone https://github.com/Gaalbu/estoque-eletronicos-api.git
    cd ~/estoque-eletronicos-api/
    ```

2. **Instalar dependências:**
    ```bash
    docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php83-composer:latest \
    composer install --ignore-platform-reqs
    ```

3. **Configurar ambiente:**
    * Copie o arquivo de exemplo: `cp .env.example .env`
    * Certifique-se de que as entradas `DB_DATABASE=laravel` e `DB_CONNECTION=pgsql` estão corretas no `.env`.

4. **Subir os containers (Docker):**
    ```bash
    ./vendor/bin/sail up -d
    ```
5. **Executar migrations e popular o banco(Seed, opcional):**
    ```bash
    ./vendor/bin/sail artisan key:generate
    ./vendor/bin/sail/artisan migrate:fresh
    ```

    Opcional:
    ```bash
    ./vendor/bin/sail/artisan migrate:fresh --seed
    ```

## Endpoints da API

A API pode ser testada em `http://localhost/api/produtos`.

| Método | Endpoint | Descrição |
| :--- | :--- | :--- |
| **GET** | `/api/produtos` | Lista todos os produtos |
| **POST** | `/api/produtos` | Cadastra um novo produto |
| **GET** | `/api/produtos/{id}` | Exibe detalhes de um produto |
| **PUT** | `/api/produtos/{id}` | Atualiza um produto existente |
| **DELETE** | `/api/produtos/{id}` | Remove um produto do sistema |

### Exemplo de JSON para criação (POST):
```json
{
    "nome": "Notebook Original",
    "marca": "marca Original",
    "numero_serie": "AV123456",
    "quantidade": 5,
    "preco": 5500.00
}
```

## Validações implementadas
* **numero_serie**: Obrigatório e único no sistema.
* **quantidade**: Deve ser um número inteiro positivo.
* **preco**: Deve ser um valor numérico.