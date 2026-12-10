CREATE TABLE funcionario (
	id  SERIAL PRIMARY KEY,
	nome VARCHAR(100) NOT NULL,
	setor VARCHAR(50) NOT NULL,
	email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE cliente(
	id  SERIAL PRIMARY KEY,
	nome VARCHAR(100) NOT NULL,
	email VARCHAR(100) NOT NULL UNIQUE,
	telefone VARCHAR(20)
);

CREATE TABLE atendimento(
	id  SERIAL PRIMARY KEY,
	cliente_id INT NOT NULL REFERENCES cliente(id),
	funcionario_id INT NOT NULL REFERENCES funcionario(id),
	data_hora TIMESTAMP NOT NULL DEFAULT NOW(),
	descricao VARCHAR(255)
);

CREATE TABLE avaliacao(
	id  SERIAL PRIMARY KEY,
	atendimento_id INT NOT NULL UNIQUE REFERENCES atendimento(id),
	nota NUMERIC(2,1) NOT NULL CHECK (nota >=1.0 AND nota<=5.0),
	comentario VARCHAR(255),
	data_avaliacao TIMESTAMP NOT NULL DEFAULT NOW()
);