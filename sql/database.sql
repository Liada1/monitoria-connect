CREATE DATABASE monitoria_db;
USE monitoria_db;

-- Tabela de Usuários (Monitores e Alunos)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'monitor', 'aluno') DEFAULT 'aluno'
);

-- Tabela de Horários de Monitoria
CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    monitor_id INT,
    subject VARCHAR(50) NOT NULL, -- Ex: Matemática, História
    room VARCHAR(20) NOT NULL,    -- Ex: Sala 102
    start_time DATETIME NOT NULL,
    status ENUM('disponivel', 'reservado') DEFAULT 'disponivel',
    FOREIGN KEY (monitor_id) REFERENCES users(id)
);

-- Inserir um usuário de teste (Senha é: 123456)
-- O hash abaixo é para '123456' usando PASSWORD_DEFAULT
INSERT INTO users (name, email, password, role) 
VALUES ('Carlos Monitor', 'carlos@escola.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'monitor');