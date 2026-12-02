CREATE TYPE prioridade_chamado AS ENUM('Baixa', 'Media', 'Alta');
CREATE TYPE status_chamado AS ENUM('Aberto', 'Andamento', 'Concluido');

CREATE TABLE IF NOT EXISTS chamados(
    id SERIAL PRIMARY KEY,
    descricao TEXT  NOT NULL,
    prioridade prioridade_chamado NOT NULL DEFAULT 'Media',
    status status_chamado NOT NULL DEFAULT 'Aberto',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO chamados (descricao, prioridade, status, titulo) VALUES(
    'Não acessa \\SRV01',
    'Alta',
    'Aberto',
     'Servidor de arquivos offline'
),
(
    'Teclado numérico do financeiro não funciona',
    'Baixa',
    'Concluido',
    'Troca de teclado'
);

ALTER TABLE chamados ADD titulo VARCHAR(255);

SELECT * FROM chamados;