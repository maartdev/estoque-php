# Estoque PHP

API de controle de estoque desenvolvida em PHP com PDO e MySQL.

## Funcionalidades

- Listar produtos em estoque
- Cadastrar novo produto
- Atualizar quantidade em estoque
- Remover produto

## Tecnologias

- PHP
- MySQL
- PDO

## Como rodar localmente

1. Instale o XAMPP
2. Clone o repositório dentro de `htdocs/`
3. Crie um banco de dados chamado `loja` no phpMyAdmin
4. Execute o SQL abaixo para criar a tabela e inserir os dados iniciais:

\```sql
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50),
    quantidade INT NOT NULL DEFAULT 0,
    preco DECIMAL(10,2) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produtos (nome, categoria, quantidade, preco) VALUES
('Notebook Dell', 'Informática', 15, 3500.00),
('Mouse USB', 'Informática', 42, 89.90),
('Cadeira Gamer', 'Móveis', 8, 1299.90);
\```
