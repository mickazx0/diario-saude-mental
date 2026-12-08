-- Só para bancos criados ANTES dos relatórios de administrador:
USE diario_saude;
ALTER TABLE usuarios ADD COLUMN is_teste TINYINT(1) NOT NULL DEFAULT 0 AFTER is_admin;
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
