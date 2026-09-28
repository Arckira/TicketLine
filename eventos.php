<?php

session_start();
require_once __DIR__ . '/db.php';

// Todo o texto dinâmico passa por aqui antes de ir para o HTML, para que
// dados da BD ou do utilizador nunca sejam interpretados como markup (XSS).
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

try {
    $bd = ligarBD();
    // Por data, para o próximo evento aparecer primeiro.
    $eventos = $bd->query(
        'SELECT nome, descricao, local, data_evento, preco, imagem FROM eventos ORDER BY data_evento'
    )->fetchAll();
} catch (PDOException $erro) {
    error_log($erro->getMessage());
    http_response_code(500);
    exit('Não foi possível carregar os eventos.');
}

$utilizador = $_SESSION['username'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos</title>
    <link rel="stylesheet" type="text/css" href="styles/Eventos.css">
</head>
<body>
    <div class="nav">
        <?php if ($utilizador !== null): ?>
            Olá, <?= e($utilizador) ?> /
            <a href="logout.php">Terminar sessão</a>
        <?php else: ?>
            <a href="Login.html">Login</a> /
            <a href="Registo.html">Registe-se</a>
        <?php endif; ?>
    </div>

    <div class="container">
        <h1>Lista de Eventos</h1>
        <?php foreach ($eventos as $evento): ?>
            <div class="evento">
                <img src="images/<?= e($evento['imagem']) ?>" alt="<?= e($evento['nome'] . ' – ' . $evento['local']) ?>">
                <div class="detalhes">
                    <h2><?= e($evento['nome']) ?></h2>
                    <p><?= e($evento['descricao']) ?></p>
                    <!-- A BD guarda a data em AAAA-MM-DD; em Portugal lê-se DD/MM/AAAA. -->
                    <p>Data: <?= e(date('d/m/Y', strtotime($evento['data_evento']))) ?></p>
                    <p>Local: <?= e($evento['local']) ?></p>
                    <!-- Vírgula decimal e ponto nos milhares, como é habitual em euros. -->
                    <p class="preco">Preço: <?= e(number_format((float) $evento['preco'], 2, ',', '.')) ?> €/pessoa</p>
                    <!-- Visível mas desativado: o carrinho está fora do âmbito deste projeto. -->
                    <button class="btn" type="button" disabled>Em breve</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
