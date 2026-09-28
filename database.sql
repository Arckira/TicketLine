-- utf8mb4 (e não utf8) porque o "utf8" do MySQL só guarda 3 bytes por carácter
-- e falharia com emojis e alguns símbolos.
CREATE DATABASE IF NOT EXISTS ticketline
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ticketline;

-- IF NOT EXISTS para que voltar a importar o ficheiro não apague as contas criadas.
CREATE TABLE IF NOT EXISTS utilizadores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    -- UNIQUE garante na própria BD que não há nomes repetidos, mesmo com pedidos em simultâneo.
    username VARCHAR(50) NOT NULL UNIQUE,
    -- 255 porque o tamanho do hash de password_hash() pode crescer se o algoritmo por omissão mudar.
    password_hash VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Os eventos são apenas dados de exemplo: recriar a tabela permite reimportar
-- o ficheiro sem duplicar o seed.
DROP TABLE IF EXISTS eventos;

CREATE TABLE eventos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    local VARCHAR(150) NOT NULL,
    data_evento DATE NOT NULL,
    -- DECIMAL em vez de FLOAT para os preços não sofrerem erros de arredondamento.
    preco DECIMAL(8,2) NOT NULL,
    -- Guarda só o nome do ficheiro: a pasta images/ é definida na página, não nos dados.
    imagem VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO eventos (nome, descricao, local, data_evento, preco, imagem) VALUES
('Tomorrowland 2027', 'Um dos maiores festivais de música eletrónica do mundo, realizado na Bélgica.', 'Boom, Bélgica', '2027-07-23', 250.00, 'tomorrowland.jpg'),
('Web Summit 2027', 'Uma das maiores conferências de tecnologia do mundo, realizada em Lisboa.', 'Lisboa, Portugal', '2027-11-08', 40.00, 'web-summit.jpg'),
('Oktoberfest 2027', 'O maior festival de cerveja do mundo, realizado anualmente na Alemanha.', 'Munique, Alemanha', '2027-09-18', 20.00, 'oktoberfest.jpg'),
('Wimbledon 2027', 'O mais antigo e prestigiado torneio de ténis do mundo, realizado em Londres.', 'Londres, Reino Unido', '2027-06-28', 120.00, 'wimbledon.jpg'),
('Rock in Rio Lisboa 2028', 'Um dos maiores festivais de música, realizado em Lisboa, Portugal.', 'Lisboa, Portugal', '2028-06-17', 50.00, 'rock-in-rio.jpg');
