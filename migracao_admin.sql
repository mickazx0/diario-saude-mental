-- Só para bancos criados ANTES da área de administrador:
USE diario_saude;
ALTER TABLE usuarios ADD COLUMN is_admin TINYINT(1) NOT NULL DEFAULT 0 AFTER senha_hash;
