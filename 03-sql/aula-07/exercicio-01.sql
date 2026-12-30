CREATE TABLE clientes (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    idade INTEGER NOT NULL CHECK (idade >= 18),
    ativo BOOLEAN DEFAULT true
);
ALTER TABLE clientes
ALTER COLUMN ativo;
SET DEFAULT true;
/*
SELECT column_name, data_type, column_default
FROM information_schema.columns
WHERE table_name = 'clientes'; 
*/
