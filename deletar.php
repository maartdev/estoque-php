<?php
require 'config/conexao.php';

$id = 1;

$stmt = $pdo->prepare(
    'DELETE FROM produtos WHERE id = :id'
);

$stmt->execute([
    'id' => $id
]);

echo 'Produto removido!';
?>