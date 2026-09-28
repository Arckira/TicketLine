<?php

require_once __DIR__ . '/db.php';

// Só POST, para as credenciais nunca aparecerem no URL nem no histórico do browser.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Registo.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// A validação no browser pode ser contornada, por isso as regras repetem-se aqui.
// A lista de caracteres permitidos evita nomes com espaços ou símbolos que
// se confundam visualmente com outros.
// mb_strlen conta caracteres; strlen contaria bytes e aceitaria, por exemplo,
// 4 letras acentuadas como se fossem 8.
if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username) || mb_strlen($password, 'UTF-8') < 8) {
    http_response_code(400);
    exit('Dados de registo inválidos: o nome de utilizador deve ter 3 a 50 letras, números ou _, e a palavra-passe pelo menos 8 caracteres.');
}

try {
    $bd = ligarBD();

    // Prepared statement: os dados seguem separados do SQL, o que impede injeção de SQL.
    $comando = $bd->prepare(
        'INSERT INTO utilizadores (username, password_hash) VALUES (:username, :password_hash)'
    );
    $comando->execute([
        ':username' => $username,
        // PASSWORD_DEFAULT gera um salt por utilizador e permite ao PHP adotar
        // um algoritmo mais forte no futuro sem mudar este código.
        ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    header('Location: Login.html');
    exit;
} catch (PDOException $erro) {
    // 23000 é a violação de integridade; nesta tabela só pode vir do UNIQUE do
    // username. Confiar na BD evita a corrida de "verificar primeiro, inserir depois".
    if ($erro->getCode() === '23000') {
        http_response_code(409);
        exit('Esse nome de utilizador já existe.');
    }

    error_log($erro->getMessage());
    http_response_code(500);
    exit('Não foi possível concluir o registo.');
}
