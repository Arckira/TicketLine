// Validação apenas para conforto do utilizador: evita um pedido ao servidor
// com campos vazios. A verificação que garante a segurança é feita no login.php.
function check_login() {
    const username = document.getElementById("username");
    const password = document.getElementById("password");
    const erro = document.getElementById("login-error");

    // Limpa o estado de uma tentativa anterior para não mostrar erros já corrigidos.
    erro.textContent = "";
    username.style.backgroundColor = "";
    password.style.backgroundColor = "";

    // trim() porque um nome feito só de espaços também conta como vazio.
    if (username.value.trim() === "") {
        erro.textContent = "Insere o nome de utilizador.";
        username.style.backgroundColor = "#ffcccc";
        username.focus();
        return false;
    }

    // Sem trim(): os espaços podem fazer parte de uma palavra-passe válida.
    if (password.value === "") {
        erro.textContent = "Insere a palavra-passe.";
        password.style.backgroundColor = "#ffcccc";
        password.focus();
        return false;
    }

    return true;
}
