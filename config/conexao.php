<?php
// Dados da conexão
$host = 'localhost';
$banco = 'loja';
$usuario = 'root';
$senha = '';

// Criando a conexão
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8",
        $usuario,
        $senha
    );

// Modo de erros
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erro na conexão: ' . $e->getMessage());
}
?>