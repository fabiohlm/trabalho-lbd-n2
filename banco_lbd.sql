CREATE SCHEMA IF NOT EXISTS `db_trabalho_lbd` DEFAULT CHARACTER SET latin1 ;
USE `db_trabalho_lbd`;

-- -----------------------------------------------------
-- Table `db_trabalho_lbd`.`usuarios`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `db_trabalho_lbd`.`usuarios` (
  `id` INT NOT NULL auto_increment,
  `cpf` VARCHAR(45) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `senha` VARCHAR(100) NOT NULL,
  `telefone` VARCHAR(45) NOT NULL,
  `nome` VARCHAR(45) NOT NULL,
  `sobrenome` VARCHAR(45) NOT NULL,
  `meta_financeira` DECIMAL(12,2) NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `email_UNIQUE` (`email` ASC),
  UNIQUE INDEX `cpf_UNIQUE` (`id` ASC))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `db_trabalho_lbd`.`Transacao`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `db_trabalho_lbd`.`Transacao` (
  `id_transacao` INT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(45) NOT NULL,
  `valor` DECIMAL(12,2) NOT NULL,
  `tipo` INT NOT NULL,
  `data` DATE NOT NULL,
  PRIMARY KEY (`id_transacao`))
ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `db_trabalho_lbd`.`grupos_usuarios` (
  `id_usuario` INT NOT NULL,
  `grupo_usuario` INT NOT NULL,
  PRIMARY KEY (`id_usuario`),
  CONSTRAINT `id`
    FOREIGN KEY (`id_usuario`)
    REFERENCES `db_trabalho_lbd`.`usuarios` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB;

CREATE USER 'dev1'@'localhost' IDENTIFIED BY '1234';
GRANT SELECT, INSERT, UPDATE, DELETE ON db_trabalho_lbd.* TO 'dev1'@'localhost';
GRANT CREATE USER ON *.* TO 'dev1'@'localhost' WITH GRANT OPTION;
FLUSH PRIVILEGES;

