<?php
require 'config/conexao.php';

$nome = 'Monitor LG';
$categoria = 'Informática';
$quantidade = '12';
$preco = '899.90';

$stmt = $pdo->prepare(
    'INSERT INTO produtos (nome, categoria, quantidade, preco) 
     VALUES (:nome, :categoria, :quantidade, :preco)'
    );


$stmt->execute([
    'nome' => $nome,
    'categoria' => $categoria,
    'quantidade' => $quantidade,
    'preco' => $preco
]);

echo 'Produto Cadastrado! ID: ' . $pdo->lastInsertID();

?>