<?php
require 'config/conexao.php';

$stmt = $pdo->query('SELECT * FROM produtos');
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($produtos as $produto) {
    echo 'ID: ' . $produto['id'] . ' | ';
    echo 'Nome: ' . $produto['nome'] . ' | ';
    echo 'Categoria: ' . $produto['categoria'] . ' | ';
    echo 'Quantidade: ' . $produto['quantidade'] . ' | ';
    echo 'Preço: R$ ' . $produto['preco'] . ' | ';
    echo '<br>';
}
?>