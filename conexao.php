<?php
// Configuração padrão do XAMPP: usuário root, sem senha.
$host = 'localhost';
$banco = 'loja_pesca';
$usuario = 'root';
$senha = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    die('Erro ao conectar no banco. Verifique se o MySQL está ligado no XAMPP e se o banco "loja_pesca" foi importado.');
}
