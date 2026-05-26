<?php
require 'config/conexao.php';

$id = 1;
$quantidade = 20;

$stmt = $pdo->prepare(
    'UPDATE produtos SET quantidade = :quantidade WHERE id = :id'
);

$stmt->execute([
    'quantidade' => $quantidade,
    'id' => $id
]);

echo 'Estoque atualizado!';

?>