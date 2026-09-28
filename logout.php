<?php

session_start();

// Limpa os dados já nesta execução, porque session_destroy() só apaga o
// ficheiro da sessão e não o array $_SESSION.
$_SESSION = [];

// Expira o cookie para o browser deixar de enviar um id de sessão que já não existe.
if (ini_get('session.use_cookies')) {
    $parametros = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $parametros['path'], $parametros['domain'], $parametros['secure'], $parametros['httponly']);
}

session_destroy();

header('Location: index.html');
exit;
