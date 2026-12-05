<?php
$host    = 'db'; // Nome do serviço definido no docker-compose.yml
$usuario = 'root';
$senha   = 'sua_senha_root_aqui';
$banco   = 'db_estoque_ti';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Falha na conexão com o banco de dados: " . $e->getMessage());
}
?>