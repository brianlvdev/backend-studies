/* 
padrao do postgresql para criar uma tabela com uma coluna
id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY 

SERIAL é bom pra cirar o id sem necessidade de criar uma sequencia
*/
CREATE TABLE clientes (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    idade INTEGER NOT NULL CHECK (idade >= 18),
    ativo BOOLEAN DEFAULT true
);
ALTER TABLE clientes
ALTER COLUMN ativo
SET DEFAULT true;
/*
SELECT column_name, data_type, column_default
FROM information_schema.columns
WHERE table_name = 'clientes'; 
*/
