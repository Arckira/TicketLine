# TicketLine

Plataforma simples de consulta de eventos e venda de bilhetes, com registo e login de utilizadores.

![Projeto académico](https://img.shields.io/badge/projeto-acad%C3%A9mico-blue)

## Funcionalidades

- Registo e login seguros: palavras-passe guardadas com `password_hash`, consultas com prepared statements e validação no servidor.
- Eventos lidos da base de dados MySQL e gerados dinamicamente.
- Barra de navegação que muda consoante haja ou não sessão iniciada.

## Stack

HTML5, CSS3, JavaScript, PHP (PDO) e MySQL, a correr em XAMPP.

## Instalação no XAMPP

1. Copiar a pasta do projeto para `htdocs` com o nome `ticketline` (por exemplo, `C:\xampp\htdocs\ticketline`).
2. Iniciar o Apache e o MySQL no painel do XAMPP.
3. Importar `database.sql` no phpMyAdmin (`http://localhost/phpmyadmin`, separador **Importar**).
4. Copiar `config.example.php` para `config.php` e ajustar as credenciais, se necessário.
5. Abrir `http://localhost/ticketline` no browser.

![Captura de ecrã](docs/screenshot.png)

## Autores

- 1200331 – José Pinheiro
- 1222586 – Tiago Gonçalves

---

Projeto de demonstração, sem afiliação com os eventos apresentados.
