<?php
/**
 * Conexão do SERCON com MySQL/MariaDB (XAMPP).
 *
 * Antes de executar:
 * 1. Abra o phpMyAdmin e selecione o banco de dados que você já utiliza.
 * 2. Altere DB_NAME abaixo para o nome EXATO desse banco.
 * 3. Se seu MySQL tiver senha, informe em DB_PASS.
 */
const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'sercon'; // Banco criado no phpMyAdmin.
const DB_USER = 'root';
const DB_PASS = ''; // Padrão do XAMPP; ajuste se você definiu uma senha.

$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log('SERCON MySQL: ' . $e->getMessage());
    http_response_code(500);
    exit('Não foi possível conectar ao MySQL. Confira se o MySQL está iniciado no XAMPP e se DB_NAME, DB_USER e DB_PASS estão corretos em config/database.php.');
}
