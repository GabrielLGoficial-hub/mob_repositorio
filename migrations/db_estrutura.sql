CREATE TABLE IF NOT EXISTS adm_usuarios(
    id int PRIMARY KEY AUTO_INCREMENT,
    usuario_nome varchar(100) NOT NULL,
    usuario_senha varchar(100) NOT NULL,
    flagTipoUsuario ENUM('administrador', 'usuario', 'organizacao', 'lider') NOT NULL,
    dataCadastro DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS adm_entidades(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome varchar(100) NOT NULL,
    cpf varchar(14) NOT NULL,
    cargo varchar(100) NOT NULL,
    idade INT NOT NULL,
    frequenciaEmDias INT NOT NULL
);

