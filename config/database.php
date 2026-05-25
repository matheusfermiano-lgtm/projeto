<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'agenda');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

//11.  Responda no comentário do arquivo: qual a diferença entre PDO::ERRMODE_EXCEPTION e PDO::ERRMODE_SILENT?


// PDO::ERRMODE_EXCEPTION lança uma exceção quando ocorre um erro, permitindo que o desenvolvedor capture e trate o erro de forma mais eficaz. 
//Já o PDO::ERRMODE_SILENT não lança exceção, mas sim retorna false em caso de erro, o que pode dificultar a identificação e tratamento do problema.

