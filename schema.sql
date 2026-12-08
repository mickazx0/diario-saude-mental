CREATE DATABASE IF NOT EXISTS diario_saude CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE diario_saude;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  is_teste TINYINT(1) NOT NULL DEFAULT 0,
  consentimento_em DATETIME NOT NULL,          -- registro do aceite (LGPD)
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE registros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  data DATE NOT NULL,
  humor TINYINT NOT NULL,                      -- 1 péssimo ... 5 ótimo
  sono_horas DECIMAL(3,1) NOT NULL,
  nota TEXT,
  UNIQUE KEY um_por_dia (usuario_id, data),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
CREATE TABLE tags (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(40) NOT NULL UNIQUE,
  tipo ENUM('habito','gatilho') NOT NULL
);
CREATE TABLE registro_tags (
  registro_id INT NOT NULL,
  tag_id INT NOT NULL,
  PRIMARY KEY (registro_id, tag_id),
  FOREIGN KEY (registro_id) REFERENCES registros(id) ON DELETE CASCADE,
  FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
);
CREATE TABLE relatorios_admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,
  titulo VARCHAR(150) NOT NULL,
  inicio DATE NOT NULL,
  fim DATE NOT NULL,
  incluir_teste TINYINT(1) NOT NULL DEFAULT 0,
  dados LONGTEXT NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (admin_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
INSERT INTO tags (nome, tipo) VALUES
 ('Estudei','habito'),('Exercício','habito'),('Meditei','habito'),('Saí com amigos','habito'),
 ('Ansiedade','gatilho'),('Família','gatilho'),('Trabalho','gatilho'),('Insônia','gatilho'),('Dinheiro','gatilho'),('Provas','gatilho');
