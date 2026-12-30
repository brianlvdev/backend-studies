-- vamos partir do ponto onde a tabela ja esta criada e precisamos adicionar estes dados nela:
/*
Nome	Email	Idade
Brian	brian@example.com	20
Pedro	pedro@example.com	25
Ana	    ana@example.com	    22
Lucas	lucas@example.com	18
Maria	maria@example.com	30 
*/
-- adicionado a tabela os novos dados:
INSERT INTO clientes(nome, email, idade)
VALUES
('Brian', 'brian@example.com', 20),
('Pedro', 'pedro@example.com', 25),
('Ana', 'ana@example.com', 22),
('Lucas', 'lucas@example.com', 18),
('Maria', 'maria@example.com', 30 );

-- consultando a tabela:
SELECT * FROM clientes;

-- alterando uma informacao da tabela:
-- vamos imaginar o ID do brian como 1.
UPDATE clientes SET idade = 21 WHERE id = 1;
-- verifica se teve a alteracao
SELECT * FROM clientes WHERE id = 1;

-- desativando cadastro de Ana:
-- vamos imaginar o ID de Ana como 3. 

DELETE FROM clientes WHERE id = 3;

-- verifica se teve a alteracao
SELECT * FROM clientes;
-- poderia tambem so colocar ana como nao ativo fazendo o cadastro dela nao aparecer mais.
UPDATE clientes SET ativo = false WHERE id = 2;
-- ou UPDATE clientes SET nome = NULL, email = NULL, idade = NULL WHERE id = 2; sei que nao permite NULL 
-- verifica se teve a alteracao
SELECT * FROM clientes WHERE id = 1;

DELETE FROM clientes WHERE id = 4;
-- verifica se teve a alteracao
SELECT * FROM clientes WHERE id = 1;

SELECT * FROM clientes WHERE ativo = true;
SELECT * FROM clientes;
