<?php

session_start();
require_once __DIR__ . '/db.php';

// Só POST, para as credenciais nunca aparecerem no URL nem no histórico do browser.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Login.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

try {
    $bd = ligarBD();

    // Prepared statement: o username vem do utilizador e nunca é concatenado no SQL.
    $comando = $bd->prepare(
        'SELECT id, username, password_hash FROM utilizadores WHERE username = :username'
    );
    $comando->execute([':username' => $username]);
    $utilizador = $comando->fetch();

    // A mesma mensagem para "utilizador não existe" e "palavra-passe errada",
    // para não revelar a quem ataca que nomes de utilizador estão registados.
    if (!$utilizador || !password_verify($password, $utilizador['password_hash'])) {
        http_response_code(401);
        exit('Credenciais inválidas.');
    }

    // Um novo id de sessão após o login impede a fixação de sessão: um id
    // conhecido antes da autenticação deixa de ser válido.
    session_regenerate_id(true);
    $_SESSION['utilizador_id'] = $utilizador['id'];
    // Guarda-se o username da BD e não o do formulário, para ficar com a grafia registada.
    $_SESSION['username'] = $utilizador['username'];

    header('Location: eventos.php');
    exit;
} catch (PDOException $erro) {
    error_log($erro->getMessage());
    http_response_code(500);
    exit('Não foi possível iniciar sessão.');
}
