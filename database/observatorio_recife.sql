-- phpMyAdmin SQL Dump
-- version 4.9.5deb2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 28-Out-2026 às 10:35
-- Versão do servidor: 8.0.42-0ubuntu0.20.04.1
-- versão do PHP: 7.4.3-4ubuntu2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `observatorio_recife`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `bairros`
--

DROP TABLE IF EXISTS `bairros`;
CREATE TABLE `bairros` (
  `id` int NOT NULL,
  `nome` varchar(120) NOT NULL,
  `rpa` tinyint NOT NULL,
  `populacao` int DEFAULT NULL,
  `setor_predominante` varchar(60) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `bairros`
--

INSERT INTO `bairros` (`id`, `nome`, `rpa`, `populacao`, `setor_predominante`, `criado_em`) VALUES
(1, 'Boa Viagem', 6, 122922, 'Serviços', '2026-10-22 12:59:04'),
(2, 'Graças', 4, 20153, 'Serviços', '2026-10-22 12:59:04'),
(3, 'Espinheiro', 3, 9265, 'Serviços', '2026-10-22 12:59:04'),
(4, 'Casa Forte', 4, 12591, 'Serviços', '2026-10-22 12:59:04'),
(5, 'Santo Amaro', 1, 30500, 'Administração Pública', '2026-10-22 12:59:04'),
(6, 'Recife (Bairro do Recife)', 1, 2262, 'Serviços', '2026-10-22 12:59:04'),
(7, 'Boa Vista', 1, 12630, 'Comércio', '2026-10-22 12:59:04'),
(8, 'Casa Amarela', 3, 29180, 'Comércio', '2026-10-22 12:59:04'),
(9, 'Água Fria', 2, 34811, 'Comércio', '2026-10-22 12:59:04'),
(10, 'Cordeiro', 4, 27979, 'Serviços', '2026-10-22 12:59:04'),
(11, 'Ibura', 6, 51000, 'Construção Civil', '2026-10-22 12:59:04'),
(12, 'Cohab', 6, 44000, 'Construção Civil', '2026-10-22 12:59:04'),
(13, 'Torrões', 4, 15380, 'Comércio', '2026-10-22 12:59:04'),
(14, 'Dois Unidos', 2, 42000, 'Construção Civil', '2026-10-22 12:59:04'),
(15, 'Várzea', 4, 70620, 'Educação', '2026-10-27 15:03:01'),
(16, 'Afogados', 5, 35700, 'Comércio', '2026-10-27 15:03:01'),
(17, 'Pina', 6, 32800, 'Serviços', '2026-10-27 15:03:01'),
(18, 'Alto José do Pinho', 3, 15600, 'Comércio', '2026-10-27 15:03:01');

-- --------------------------------------------------------

--
-- Estrutura da tabela `bases_dados`
--

DROP TABLE IF EXISTS `bases_dados`;
CREATE TABLE `bases_dados` (
  `id` int NOT NULL,
  `nome` varchar(180) NOT NULL,
  `formato` varchar(10) NOT NULL,
  `tamanho` varchar(30) DEFAULT NULL,
  `atualizacao` varchar(30) DEFAULT NULL,
  `orgao` varchar(120) DEFAULT NULL,
  `url` varchar(400) DEFAULT NULL,
  `publicado` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `bases_dados`
--

INSERT INTO `bases_dados` (`id`, `nome`, `formato`, `tamanho`, `atualizacao`, `orgao`, `url`, `publicado`) VALUES
(1, 'Base RAIS consolidada por bairro', 'CSV', '12.4 MB', 'Q3 2023', 'Ministério do Trabalho / RAIS', NULL, 1),
(2, 'CAGED — admissões e desligamentos', 'CSV', '8.1 MB', 'Q3 2023', 'Ministério do Trabalho / CAGED', NULL, 1),
(3, 'Censo 2022 — rendimento domiciliar', 'CSV', '5.6 MB', '2023', 'IBGE', NULL, 1),
(4, 'Dicionário de variáveis e metodologia', 'PDF', '0.9 MB', 'Q3 2024', 'Observatório do Recife', NULL, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `boletins`
--

DROP TABLE IF EXISTS `boletins`;
CREATE TABLE `boletins` (
  `id` int NOT NULL,
  `titulo` varchar(180) NOT NULL,
  `periodo` varchar(60) NOT NULL,
  `resumo` text,
  `arquivo_url` varchar(400) DEFAULT NULL,
  `arquivo_info` varchar(60) DEFAULT NULL,
  `publicado` tinyint(1) NOT NULL DEFAULT '1',
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `boletins`
--

INSERT INTO `boletins` (`id`, `titulo`, `periodo`, `resumo`, `arquivo_url`, `arquivo_info`, `publicado`, `criado_em`) VALUES
(1, 'Impacto do Carnaval no Trabalho Informal', 'Fevereiro 2024', 'Estimativa da ocupação temporária gerada pelo ciclo carnavalesco e efeitos sobre a renda de ambulantes e artistas nas RPAs 1 e 3.', NULL, 'PDF 2.4MB', 1, '2026-10-22 12:59:06'),
(2, 'Juventude e Primeiro Emprego: Desafios', 'Janeiro 2024', 'Análise da desocupação na faixa de 18 a 24 anos, com recorte territorial e recomendações para programas de qualificação.', NULL, 'PDF 1.8MB', 1, '2026-10-22 12:59:06'),
(3, 'Renda do Trabalho e Desigualdade Territorial', 'Novembro 2023', 'Comparação entre bairros de maior e menor rendimento médio, índice de Gini municipal e concentração da massa salarial.', NULL, 'PDF 3.1MB', 1, '2026-10-22 12:59:06'),
(4, 'Porto Digital e a Massa Salarial de Serviços', 'Setembro 2022', 'Contribuição do ecossistema de tecnologia para o estoque de empregos formais e para a renda média das RPAs centrais.', NULL, 'PDF 2.2MB', 1, '2026-10-22 12:59:06');

-- --------------------------------------------------------

--
-- Estrutura da tabela `downloads`
--

DROP TABLE IF EXISTS `downloads`;
CREATE TABLE `downloads` (
  `id` int NOT NULL,
  `recurso` varchar(180) NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `downloads`
--

INSERT INTO `downloads` (`id`, `recurso`, `tipo`, `criado_em`) VALUES
(1, 'Indicadores por bairro (CSV)', 'csv', '2026-10-22 13:04:25'),
(2, 'Indicadores por bairro (CSV)', 'csv', '2026-10-22 13:05:45'),
(3, 'Indicadores por bairro (CSV)', 'csv', '2026-10-22 14:05:57'),
(4, 'Indicadores por bairro (CSV)', 'csv', '2026-10-27 15:03:55');

-- --------------------------------------------------------

--
-- Estrutura da tabela `faixas_etarias`
--

DROP TABLE IF EXISTS `faixas_etarias`;
CREATE TABLE `faixas_etarias` (
  `id` int NOT NULL,
  `faixa` varchar(60) NOT NULL,
  `ocupacao` decimal(5,2) NOT NULL,
  `desocupacao` decimal(5,2) NOT NULL,
  `renda_media` decimal(12,2) NOT NULL,
  `ordem` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `faixas_etarias`
--

INSERT INTO `faixas_etarias` (`id`, `faixa`, `ocupacao`, `desocupacao`, `renda_media`, `ordem`) VALUES
(1, '18 a 24 anos', '46.20', '24.80', '1780.00', 1),
(2, '25 a 34 anos', '72.40', '13.10', '3040.00', 2),
(3, '35 a 44 anos', '78.90', '9.40', '4120.00', 3),
(4, '45 a 59 anos', '68.10', '8.20', '4460.00', 4),
(5, '60+ anos', '24.60', '6.10', '3890.00', 5);

-- --------------------------------------------------------

--
-- Estrutura da tabela `faixas_renda`
--

DROP TABLE IF EXISTS `faixas_renda`;
CREATE TABLE `faixas_renda` (
  `id` int NOT NULL,
  `faixa` varchar(60) NOT NULL,
  `pessoas` int NOT NULL,
  `ordem` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `faixas_renda`
--

INSERT INTO `faixas_renda` (`id`, `faixa`, `pessoas`, `ordem`) VALUES
(1, 'Até 1 SM', 96400, 1),
(2, '1 a 2 SM', 214800, 2),
(3, '2 a 5 SM', 318200, 3),
(4, '5 a 10 SM', 142600, 4),
(5, '10 a 20 SM', 48900, 5),
(6, '20+ SM', 21200, 6);

-- --------------------------------------------------------

--
-- Estrutura da tabela `indicadores_bairro`
--

DROP TABLE IF EXISTS `indicadores_bairro`;
CREATE TABLE `indicadores_bairro` (
  `id` int NOT NULL,
  `bairro_id` int NOT NULL,
  `periodo` varchar(20) NOT NULL,
  `genero` enum('todos','homens','mulheres') NOT NULL DEFAULT 'todos',
  `renda_media` decimal(12,2) DEFAULT NULL,
  `empregos_formais` int DEFAULT NULL,
  `saldo` int DEFAULT NULL,
  `informalidade` decimal(5,2) DEFAULT NULL,
  `desemprego_jovem` decimal(5,2) DEFAULT NULL,
  `observacoes` int DEFAULT NULL,
  `fonte` varchar(120) DEFAULT NULL,
  `publicado` tinyint(1) NOT NULL DEFAULT '1',
  `atualizado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `indicadores_bairro`
--

INSERT INTO `indicadores_bairro` (`id`, `bairro_id`, `periodo`, `genero`, `renda_media`, `empregos_formais`, `saldo`, `informalidade`, `desemprego_jovem`, `observacoes`, `fonte`, `publicado`) VALUES
(1, 1, '2024 T3', 'todos', '7210.00', 62480, 412, '18.20', '11.40', 1820, 'RAIS/CAGED', 1),
(2, 2, '2024 T3', 'todos', '6840.00', 18310, 96, '19.60', '12.10', 940, 'RAIS/CAGED', 1),
(3, 3, '2024 T3', 'todos', '6120.00', 12904, 58, '20.40', '12.80', 720, 'RAIS/CAGED', 1),
(4, 4, '2024 T3', 'todos', '5950.00', 9820, 41, '21.10', '13.20', 610, 'RAIS/CAGED', 1),
(5, 5, '2024 T3', 'todos', '3980.00', 44210, 233, '31.50', '19.70', 1310, 'RAIS/CAGED', 1),
(6, 6, '2024 T3', 'todos', '5240.00', 31680, 318, '24.80', '15.90', 880, 'RAIS/CAGED', 1),
(7, 7, '2024 T3', 'todos', '4310.00', 38940, 142, '28.90', '17.40', 1180, 'RAIS/CAGED', 1),
(8, 8, '2024 T3', 'todos', '2980.00', 16120, 74, '36.70', '21.60', 990, 'RAIS/CAGED', 1),
(9, 9, '2024 T3', 'todos', '2140.00', 8940, -18, '44.30', '26.80', 860, 'RAIS/CAGED', 1),
(10, 10, '2024 T3', 'todos', '3120.00', 14380, 62, '34.10', '20.40', 910, 'RAIS/CAGED', 1),
(11, 11, '2024 T3', 'todos', '1720.00', 6210, -42, '52.60', '31.20', 640, 'RAIS/CAGED', 1),
(12, 12, '2024 T3', 'todos', '1840.00', 5410, -12, '49.80', '29.60', 580, 'RAIS/CAGED', 1),
(13, 13, '2024 T3', 'todos', '2010.00', 4980, 9, '47.20', '28.10', 430, 'RAIS/CAGED', 1),
(14, 14, '2024 T3', 'todos', '1680.00', 3820, -31, '54.90', '32.70', 520, 'RAIS/CAGED', 1),
(16, 1, '2024 T3', 'homens', '8003.10', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(17, 2, '2024 T3', 'homens', '7592.40', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(18, 3, '2024 T3', 'homens', '6793.20', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(19, 4, '2024 T3', 'homens', '6604.50', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(20, 5, '2024 T3', 'homens', '4417.80', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(21, 6, '2024 T3', 'homens', '5816.40', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(22, 7, '2024 T3', 'homens', '4784.10', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(23, 8, '2024 T3', 'homens', '3307.80', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(24, 9, '2024 T3', 'homens', '2375.40', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(25, 10, '2024 T3', 'homens', '3463.20', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(26, 11, '2024 T3', 'homens', '1909.20', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(27, 12, '2024 T3', 'homens', '2042.40', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(28, 13, '2024 T3', 'homens', '2231.10', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(29, 14, '2024 T3', 'homens', '1864.80', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(31, 1, '2024 T3', 'mulheres', '6416.90', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(32, 2, '2024 T3', 'mulheres', '6087.60', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(33, 3, '2024 T3', 'mulheres', '5446.80', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(34, 4, '2024 T3', 'mulheres', '5295.50', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(35, 5, '2024 T3', 'mulheres', '3542.20', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(36, 6, '2024 T3', 'mulheres', '4663.60', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(37, 7, '2024 T3', 'mulheres', '3835.90', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(38, 8, '2024 T3', 'mulheres', '2652.20', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(39, 9, '2024 T3', 'mulheres', '1904.60', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(40, 10, '2024 T3', 'mulheres', '2776.80', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(41, 11, '2024 T3', 'mulheres', '1530.80', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(42, 12, '2024 T3', 'mulheres', '1637.60', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(43, 13, '2024 T3', 'mulheres', '1788.90', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(44, 14, '2024 T3', 'mulheres', '1495.20', NULL, NULL, NULL, NULL, NULL, 'RAIS', 1),
(45, 1, '2025 T1', 'todos', '7380.00', 63100, 420, '17.90', '11.10', 1820, 'RAIS/CAGED', 1),
(46, 1, '2025 T1', 'homens', '7950.00', 33800, 260, '16.20', '10.40', 950, 'RAIS/CAGED', 1),
(47, 1, '2025 T1', 'mulheres', '6780.00', 29300, 160, '19.80', '12.00', 870, 'RAIS/CAGED', 1),
(48, 11, '2025 T1', 'todos', '1790.00', 6320, -25, '51.80', '30.40', 640, 'RAIS/CAGED', 1),
(49, 8, '2025 T1', 'todos', '2950.00', 9800, 75, '34.50', '21.70', 410, 'RAIS/CAGED', 1),
(50, 15, '2025 T1', 'todos', '2480.00', 12400, 90, '38.20', '24.90', 520, 'RAIS/CAGED', 1),
(51, 5, '2025 T1', 'todos', '3120.00', 21500, 130, '29.40', '18.60', 380, 'RAIS/CAGED', 1),
(52, 16, '2025 T1', 'todos', '2310.00', 8700, -10, '41.00', '26.30', 290, 'RAIS/CAGED', 1),
(53, 17, '2025 T1', 'todos', '5640.00', 14200, 95, '21.30', '13.50', 330, 'RAIS/CAGED', 1),
(54, 18, '2025 T1', 'todos', '1420.00', 1900, 3, '55.70', '34.80', 3, 'RAIS/CAGED', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `recorte_genero`
--

DROP TABLE IF EXISTS `recorte_genero`;
CREATE TABLE `recorte_genero` (
  `id` int NOT NULL,
  `grupo` varchar(30) NOT NULL,
  `renda_media` decimal(12,2) NOT NULL,
  `participacao` decimal(5,2) NOT NULL,
  `informalidade` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `recorte_genero`
--

INSERT INTO `recorte_genero` (`id`, `grupo`, `renda_media`, `participacao`, `informalidade`) VALUES
(1, 'Homens', '4210.00', '54.80', '26.40'),
(2, 'Mulheres', '3380.00', '45.20', '31.90');

-- --------------------------------------------------------

--
-- Estrutura da tabela `series_setoriais`
--

DROP TABLE IF EXISTS `series_setoriais`;
CREATE TABLE `series_setoriais` (
  `id` int NOT NULL,
  `periodo` varchar(20) NOT NULL,
  `setor` varchar(60) NOT NULL,
  `admissoes` int DEFAULT '0',
  `desligamentos` int DEFAULT '0',
  `participacao` decimal(5,2) DEFAULT NULL,
  `empregos` int DEFAULT NULL,
  `renda_media` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `series_setoriais`
--

INSERT INTO `series_setoriais` (`id`, `periodo`, `setor`, `admissoes`, `desligamentos`, `participacao`, `empregos`, `renda_media`) VALUES
(1, '2022 T1', 'Serviços', 24100, 22800, '58.40', 316600, '4380.00'),
(2, '2022 T3', 'Serviços', 26200, 24100, '58.40', 316600, '4380.00'),
(3, '2023 T1', 'Serviços', 26900, 25400, '58.40', 316600, '4380.00'),
(4, '2023 T3', 'Serviços', 28400, 25700, '58.40', 316600, '4380.00'),
(5, '2024 T1', 'Serviços', 29300, 27200, '58.40', 316600, '4380.00'),
(6, '2024 T3', 'Serviços', 30800, 27600, '58.40', 316600, '4380.00'),
(7, '2022 T1', 'Comércio', 9100, 8700, '21.70', 117640, '2410.00'),
(8, '2022 T3', 'Comércio', 9800, 9200, '21.70', 117640, '2410.00'),
(9, '2023 T1', 'Comércio', 10100, 9600, '21.70', 117640, '2410.00'),
(10, '2023 T3', 'Comércio', 10700, 9700, '21.70', 117640, '2410.00'),
(11, '2024 T1', 'Comércio', 11000, 10300, '21.70', 117640, '2410.00'),
(12, '2024 T3', 'Comércio', 11600, 10400, '21.70', 117640, '2410.00'),
(13, '2022 T1', 'Administração Pública', 3100, 2900, '9.80', 53120, '5210.00'),
(14, '2022 T3', 'Administração Pública', 3300, 3000, '9.80', 53120, '5210.00'),
(15, '2023 T1', 'Administração Pública', 3400, 3200, '9.80', 53120, '5210.00'),
(16, '2023 T3', 'Administração Pública', 3600, 3200, '9.80', 53120, '5210.00'),
(17, '2024 T1', 'Administração Pública', 3700, 3400, '9.80', 53120, '5210.00'),
(18, '2024 T3', 'Administração Pública', 3900, 3500, '9.80', 53120, '5210.00'),
(19, '2022 T1', 'Indústria', 2600, 2500, '6.20', 33610, '3120.00'),
(20, '2022 T3', 'Indústria', 2800, 2600, '6.20', 33610, '3120.00'),
(21, '2023 T1', 'Indústria', 2900, 2700, '6.20', 33610, '3120.00'),
(22, '2023 T3', 'Indústria', 3000, 2700, '6.20', 33610, '3120.00'),
(23, '2024 T1', 'Indústria', 3100, 2900, '6.20', 33610, '3120.00'),
(24, '2024 T3', 'Indústria', 3300, 2900, '6.20', 33610, '3120.00'),
(25, '2022 T1', 'Construção Civil', 2300, 2200, '3.90', 21140, '2180.00'),
(26, '2022 T3', 'Construção Civil', 2700, 2700, '3.90', 21140, '2180.00'),
(27, '2023 T1', 'Construção Civil', 2800, 2900, '3.90', 21140, '2180.00'),
(28, '2023 T3', 'Construção Civil', 3000, 2900, '3.90', 21140, '2180.00'),
(29, '2024 T1', 'Construção Civil', 3200, 3000, '3.90', 21140, '2180.00'),
(30, '2024 T3', 'Construção Civil', 3300, 3100, '3.90', 21140, '2180.00');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nome` varchar(120) NOT NULL,
  `email` varchar(180) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `papel` enum('admin','editor','viewer') NOT NULL DEFAULT 'viewer',
  `status` enum('pendente','ativo','recusado') NOT NULL DEFAULT 'ativo',
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `usuarios`
--


--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `bairros`
--
ALTER TABLE `bairros`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `bases_dados`
--
ALTER TABLE `bases_dados`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `boletins`
--
ALTER TABLE `boletins`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `downloads`
--
ALTER TABLE `downloads`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `faixas_etarias`
--
ALTER TABLE `faixas_etarias`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `faixas_renda`
--
ALTER TABLE `faixas_renda`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `indicadores_bairro`
--
ALTER TABLE `indicadores_bairro`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_indicador` (`bairro_id`,`periodo`,`genero`);

--
-- Índices para tabela `recorte_genero`
--
ALTER TABLE `recorte_genero`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `series_setoriais`
--
ALTER TABLE `series_setoriais`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `bairros`
--
ALTER TABLE `bairros`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `bases_dados`
--
ALTER TABLE `bases_dados`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `boletins`
--
ALTER TABLE `boletins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `downloads`
--
ALTER TABLE `downloads`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `faixas_etarias`
--
ALTER TABLE `faixas_etarias`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `faixas_renda`
--
ALTER TABLE `faixas_renda`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `indicadores_bairro`
--
ALTER TABLE `indicadores_bairro`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT de tabela `recorte_genero`
--
ALTER TABLE `recorte_genero`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `series_setoriais`
--
ALTER TABLE `series_setoriais`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `indicadores_bairro`
--
ALTER TABLE `indicadores_bairro`
  ADD CONSTRAINT `fk_ind_bairro` FOREIGN KEY (`bairro_id`) REFERENCES `bairros` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
