-- SERCON: estrutura inicial para MySQL/MariaDB.
-- No phpMyAdmin, selecione o banco de dados EXISTENTE e importe este arquivo.
-- Este script cria somente a tabela; não cria nem renomeia o banco de dados.

CREATE TABLE IF NOT EXISTS empresas (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    cnpj VARCHAR(18) NOT NULL,
    razao_social VARCHAR(180) NOT NULL,
    inscricao_estadual VARCHAR(30) NULL,
    uf CHAR(2) NOT NULL,
    ativa TINYINT(1) NOT NULL DEFAULT 1,
    criada_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ultimo_acesso DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_empresas_cnpj (cnpj),
    KEY idx_empresas_razao_social (razao_social),
    KEY idx_empresas_uf (uf)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
