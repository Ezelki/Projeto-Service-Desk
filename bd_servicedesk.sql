-- --------------------------------------------------------
-- Servidor:                     127.0.0.1
-- Versão do servidor:           10.4.32-MariaDB - mariadb.org binary distribution
-- OS do Servidor:               Win64
-- HeidiSQL Versão:              12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Copiando estrutura do banco de dados para bd_servicedesk
CREATE DATABASE IF NOT EXISTS `bd_servicedesk` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `bd_servicedesk`;

-- Copiando estrutura para tabela bd_servicedesk.incidentes
CREATE TABLE IF NOT EXISTS `incidentes` (
  `cod_incidente` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` int(11) NOT NULL DEFAULT 0,
  `atendente` int(11) DEFAULT NULL,
  `assunto` varchar(50) NOT NULL,
  `descricao` varchar(500) NOT NULL,
  `data_abertura` date NOT NULL,
  `data_previsao` date NOT NULL,
  `data_resolucao` date NOT NULL,
  `urgencia` varchar(10) NOT NULL DEFAULT '',
  `status` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`cod_incidente`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela bd_servicedesk.incidentes: ~3 rows (aproximadamente)
INSERT INTO `incidentes` (`cod_incidente`, `usuario`, `atendente`, `assunto`, `descricao`, `data_abertura`, `data_previsao`, `data_resolucao`, `urgencia`, `status`) VALUES
	(4, 45, 1, 'Erro no sistema de login', 'Usuário não consegue acessar com suas credenciais.', '2025-05-27', '2025-06-01', '2025-06-30', 'Alta', 'Aberto'),
	(5, 3, 1, 'Problemas com a impressora', 'A impressora travou e n?o imprime mais do PC, somente do pendrive.', '2025-05-27', '2025-07-02', '0000-00-00', 'Media', 'Aberto'),
	(10, 0, NULL, 'Erros ao Imprimir', 'Impressora com erro na hora de imprimir', '0000-00-00', '2025-07-02', '0000-00-00', 'Baixa', 'Aberto');

-- Copiando estrutura para tabela bd_servicedesk.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `cod_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL DEFAULT '0',
  `email` varchar(30) NOT NULL DEFAULT '0',
  `cpf` varchar(30) NOT NULL DEFAULT '0',
  `senha` varchar(10) NOT NULL DEFAULT '0',
  `nivel` varchar(50) NOT NULL DEFAULT '0',
  PRIMARY KEY (`cod_usuario`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela bd_servicedesk.usuarios: ~4 rows (aproximadamente)
INSERT INTO `usuarios` (`cod_usuario`, `nome`, `email`, `cpf`, `senha`, `nivel`) VALUES
	(1, 'Luiz Claudio', 'pedro@gmail.com', '000.111.222-77', 'ddd', 'Atendente'),
	(3, 'Mariele Almeida', 'mari@yahoo.com', '112.332.222-88', 'E@', 'Solicitante'),
	(45, 'Paulo Roberto Cordova', 'paulo@eu.com.br', '222.999.785-99', '123', 'Administrador'),
	(60, 'Maria Souza', 'maria.souza@ifsc.edu.br', '999.999.999-99', 'minhaSenha', '1');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
