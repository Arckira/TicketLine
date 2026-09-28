<?php

// Verificado antes do require para não deixar o PHP mostrar um erro fatal
// com o caminho completo do ficheiro no servidor.
if (!is_file(__DIR__ . '/config.php')) {
    error_log('TicketLine: falta o ficheiro config.php (copiar de config.example.php).');
    http_response_code(500);
    exit('O serviço está temporariamente indisponível.');
}

require_once __DIR__ . '/config.php';

function ligarBD(): PDO
{
    try {
        // O charset vai no DSN para a ligação usar utf8mb4 desde o início,
        // o que evita texto com acentos corrompido.
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        return new PDO($dsn, DB_USER, DB_PASS, [
            // Exceções em vez de falhas silenciosas: cada script decide o que fazer no catch.
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // Só arrays associativos, para não duplicar cada coluna com índice numérico.
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $erro) {
        // O detalhe vai só para o log: a mensagem da exceção pode revelar o
        // utilizador, o servidor ou o nome da base de dados.
        error_log($erro->getMessage());
        http_response_code(500);
        exit('Não foi possível ligar à base de dados.');
    }
}
