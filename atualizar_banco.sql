-- Atualiza um banco criado com uma versão antiga do schema.sql (sem apagar dados).
-- Funciona no MariaDB do XAMPP. Importe no phpMyAdmin.
USE diario_saude;
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS is_admin TINYINT(1) NOT NULL DEFAULT 0 AFTER senha_hash;
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS is_teste TINYINT(1) NOT NULL DEFAULT 0 AFTER is_admin;
CREATE TABLE IF NOT EXISTS relatorios_admin (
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
