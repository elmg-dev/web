CREATE DATABASE IF NOT EXISTS barbearia_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barbearia_db;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_nome VARCHAR(100) NOT NULL,
    servico VARCHAR(50) NOT NULL,
    data_atendimento DATE NOT NULL,
    hora_atendimento TIME NOT NULL,
    status ENUM('Agendado', 'Concluído', 'Cancelado') DEFAULT 'Agendado'
);

-- E-mail: admin@barbearia.com
-- Senha: password
INSERT INTO usuarios (nome, email, senha) VALUES 
('Barbeiro Chefe', 'admin@barbearia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO agendamentos (cliente_nome, servico, data_atendimento, hora_atendimento, status) VALUES 
('Carlos Eduardo', 'Corte + Barba', CURDATE(), '10:00:00', 'Agendado'),
('Eric Lopes', 'Corte Degradê', CURDATE(), '11:30:00', 'Concluído'),
('Carlos Daniel', 'Barba Terapia', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:00:00', 'Cancelado');