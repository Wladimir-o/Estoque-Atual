-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 10/04/2024 às 16:51
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `portal-cievs`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `agravos`
--

CREATE TABLE `agravos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `agravos`
--

INSERT INTO `agravos` (`id`, `title`, `description`, `ativo`, `created_at`, `updated_at`) VALUES
(7, 'MONITOR', 'Monitor-HP', 1, '2022-12-29 18:08:17', '2024-01-25 15:21:40'),
(9, 'TECLADO', 'TECLADO', 1, '2022-12-29 18:25:08', '2024-01-25 15:22:05'),
(10, 'ESTABILIZADOR', 'ESTABILIZADOR', 1, '2022-12-29 18:25:56', '2024-01-25 15:23:37'),
(11, 'GABINETE', 'GABINETE', 1, '2022-12-29 18:32:36', '2024-01-25 15:24:19'),
(12, 'NOTBOOK-DATEN', 'NOTBOOK-DATEN', 1, '2022-12-29 18:34:18', '2024-01-25 15:29:24'),
(13, 'NOTBOOK-POSITIVO', 'NOTBOOK-POSITIVO', 1, '2022-12-29 18:36:52', '2024-01-25 15:29:09'),
(14, 'Malária', NULL, 0, '2022-12-29 19:50:26', '2022-12-29 19:50:26'),
(15, 'HD', 'HDs', 1, '2022-12-29 19:57:41', '2024-01-25 15:28:47'),
(19, 'MEMÓRIA', 'MEMÓRIA', 1, '2023-01-11 20:12:31', '2024-01-25 15:26:27'),
(7, 'MONITOR', 'Monitor-HP', 1, '2022-12-29 21:08:17', '2024-01-25 15:21:40'),
(9, 'TECLADO', 'TECLADO', 1, '2022-12-29 21:25:08', '2024-01-25 15:22:05'),
(10, 'ESTABILIZADOR', 'ESTABILIZADOR', 1, '2022-12-29 21:25:56', '2024-01-25 15:23:37'),
(11, 'GABINETE', 'GABINETE', 1, '2022-12-29 21:32:36', '2024-01-25 15:24:19'),
(12, 'NOTBOOK-DATEN', 'NOTBOOK-DATEN', 1, '2022-12-29 21:34:18', '2024-01-25 15:29:24'),
(13, 'NOTBOOK-POSITIVO', 'NOTBOOK-POSITIVO', 1, '2022-12-29 21:36:52', '2024-01-25 15:29:09'),
(14, 'Malária', NULL, 0, '2022-12-29 22:50:26', '2022-12-29 22:50:26'),
(15, 'HD', 'HDs', 1, '2022-12-29 22:57:41', '2024-01-25 15:28:47'),
(19, 'MEMÓRIA', 'MEMÓRIA', 1, '2023-01-11 23:12:31', '2024-01-25 15:26:27');

-- --------------------------------------------------------

--
-- Estrutura para tabela `campos_customizados`
--

CREATE TABLE `campos_customizados` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_agravo` bigint(20) UNSIGNED NOT NULL,
  `nome_campo` varchar(255) NOT NULL,
  `obrigatorio` varchar(255) DEFAULT NULL,
  `tipo_do_campo` varchar(250) NOT NULL,
  `opcoes_resposta` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `campos_customizados`
--

INSERT INTO `campos_customizados` (`id`, `id_agravo`, `nome_campo`, `obrigatorio`, `tipo_do_campo`, `opcoes_resposta`, `created_at`, `updated_at`) VALUES
(3, 9, 'colera Alterada', '1', 'opcao_unica', 'Aumento do volume das glândulas salivares, Outros', '2023-01-12 13:17:01', '2023-03-07 21:08:21'),
(6, 11, 'teste 2', '1', 'lista', 'Febre Teste, Dor na face teste, Aumento do volume das glândulas salivares, Outros', '2023-01-19 14:31:37', '2023-01-19 14:48:06'),
(8, 7, 'Sinais e sintomas', '1', 'opcao_unica', 'Febre, Dor na face, Aumento do volume das glândulas salivares, Outros', '2023-02-03 16:52:58', '2023-02-03 16:52:58'),
(9, 7, 'Data de início dos sintomas', '1', 'data', '-', '2023-02-03 16:53:42', '2023-02-03 16:53:42'),
(10, 7, 'Fases da Doença', '1', 'pode_marcar_varias_opcoes', 'Inicial, Intermediaria, Final, Pós Sintomas', '2023-02-07 13:45:18', '2023-02-07 14:45:58'),
(12, 7, 'Quais os Reflexos neurológicos?', '1', 'opcao_unica', 'Normais, Aumentados, Reduzidos e/ou ausentes, Ignorado', '2023-02-07 14:18:41', '2023-02-07 14:18:41'),
(13, 7, 'Nome do hospital?', '1', 'lista', 'Restauração, Getúlio Vargas, Barão de Lucena, Português', '2023-02-07 14:36:17', '2023-02-07 14:36:17'),
(14, 7, 'Qual alimento?', '1', 'campo_aberto', '-', '2023-02-09 13:55:31', '2023-02-09 13:55:31'),
(15, 7, 'Data Fim dos Sintomas', '1', 'data', '-', '2023-02-14 15:03:54', '2023-02-14 15:03:54'),
(16, 7, 'QUal seu nome?', '1', 'campo_aberto', '.', '2023-03-09 20:13:03', '2023-03-09 20:13:03'),
(17, 20, 'Especificação do evento', '1', 'opcao_unica', 'Caso, óbito', '2023-04-13 18:24:03', '2023-04-13 18:24:03'),
(18, 20, 'Data do acidente', '1', 'data', '.', '2023-04-13 18:26:05', '2023-04-13 18:49:19'),
(19, 20, 'Paciente foi hospitalizado?', '1', 'opcao_unica', 'Sim,Não,Ignorado', '2023-04-13 18:28:37', '2023-04-13 18:28:37'),
(20, 20, 'Data da hospitalização', '1', 'data', '.', '2023-04-13 18:29:42', '2023-04-13 18:29:42'),
(21, 20, 'Local da Hospitalização', '1', 'campo_aberto', '.', '2023-04-13 18:30:21', '2023-04-13 18:30:21'),
(22, 20, 'Tipo do acidente', '1', 'opcao_unica', 'Típico, Trajeto', '2023-04-13 18:31:09', '2023-04-13 18:31:09'),
(23, 20, 'Nome da empresa ou empregador', '1', 'campo_aberto', '.', '2023-04-13 18:31:55', '2023-04-13 18:31:55'),
(24, 20, 'Município da empresa ou empregador', '1', 'lista', 'Recife, Caruaru,Ceará', '2023-04-13 18:33:45', '2023-04-13 18:33:45'),
(25, 20, 'Foi realizada a notificação de acidente de trabalho no Sinan?', '1', 'opcao_unica', 'Sim,Não,Não sabe informar', '2023-04-13 18:35:04', '2023-04-13 18:35:04'),
(26, 20, 'Número da notificação no Sinan', '1', 'campo_aberto', '.', '2023-04-13 18:35:38', '2023-04-13 18:35:38'),
(27, 20, 'Situação do trabalhador no mercado de trabalho', '1', 'lista', 'Empregado registrado com carteira assinada,Empregado não registrado,Autônomo,Conta Própria,Servidor Público Estatutário,Servidor Público Celetista,Aposentado,Desempregado,Trabalho temporário,Cooperativado,Trabalhador', '2023-04-13 18:37:10', '2023-04-13 18:37:10'),
(28, 20, 'Local onde ocorreu o acidente', '1', 'lista', 'Domicílio,Empresa,Instalações de terceiros,Outros', '2023-04-13 18:39:14', '2023-04-13 18:39:14'),
(29, 20, 'Estado de ocorrência', '1', 'lista', 'Pernambuco, Ceará, Caruaru ,Garanhus ,  Paraná, Goias', '2023-04-13 18:42:06', '2023-04-13 18:42:06'),
(30, 20, 'Município de ocorrência', '1', 'lista', 'Abreu e Lima, Camaragibe, Carnaubeira da Penha, Custódia, Inajá, Parnamirim , Serra Talhada, Sertânia Tabira', '2023-04-13 18:45:51', '2023-04-13 18:45:51'),
(3, 9, 'colera Alterada', '1', 'opcao_unica', 'Aumento do volume das glândulas salivares, Outros', '2023-01-12 16:17:01', '2023-03-08 00:08:21'),
(6, 11, 'teste 2', '1', 'lista', 'Febre Teste, Dor na face teste, Aumento do volume das glândulas salivares, Outros', '2023-01-19 17:31:37', '2023-01-19 17:48:06'),
(8, 7, 'Sinais e sintomas', '1', 'opcao_unica', 'Febre, Dor na face, Aumento do volume das glândulas salivares, Outros', '2023-02-03 19:52:58', '2023-02-03 19:52:58'),
(9, 7, 'Data de início dos sintomas', '1', 'data', '-', '2023-02-03 19:53:42', '2023-02-03 19:53:42'),
(10, 7, 'Fases da Doença', '1', 'pode_marcar_varias_opcoes', 'Inicial, Intermediaria, Final, Pós Sintomas', '2023-02-07 16:45:18', '2023-02-07 17:45:58'),
(12, 7, 'Quais os Reflexos neurológicos?', '1', 'opcao_unica', 'Normais, Aumentados, Reduzidos e/ou ausentes, Ignorado', '2023-02-07 17:18:41', '2023-02-07 17:18:41'),
(13, 7, 'Nome do hospital?', '1', 'lista', 'Restauração, Getúlio Vargas, Barão de Lucena, Português', '2023-02-07 17:36:17', '2023-02-07 17:36:17'),
(14, 7, 'Qual alimento?', '1', 'campo_aberto', '-', '2023-02-09 16:55:31', '2023-02-09 16:55:31'),
(15, 7, 'Data Fim dos Sintomas', '1', 'data', '-', '2023-02-14 18:03:54', '2023-02-14 18:03:54'),
(16, 7, 'QUal seu nome?', '1', 'campo_aberto', '.', '2023-03-09 23:13:03', '2023-03-09 23:13:03'),
(17, 20, 'Especificação do evento', '1', 'opcao_unica', 'Caso, óbito', '2023-04-13 21:24:03', '2023-04-13 21:24:03'),
(18, 20, 'Data do acidente', '1', 'data', '.', '2023-04-13 21:26:05', '2023-04-13 21:49:19'),
(19, 20, 'Paciente foi hospitalizado?', '1', 'opcao_unica', 'Sim,Não,Ignorado', '2023-04-13 21:28:37', '2023-04-13 21:28:37'),
(20, 20, 'Data da hospitalização', '1', 'data', '.', '2023-04-13 21:29:42', '2023-04-13 21:29:42'),
(21, 20, 'Local da Hospitalização', '1', 'campo_aberto', '.', '2023-04-13 21:30:21', '2023-04-13 21:30:21'),
(22, 20, 'Tipo do acidente', '1', 'opcao_unica', 'Típico, Trajeto', '2023-04-13 21:31:09', '2023-04-13 21:31:09'),
(23, 20, 'Nome da empresa ou empregador', '1', 'campo_aberto', '.', '2023-04-13 21:31:55', '2023-04-13 21:31:55'),
(24, 20, 'Município da empresa ou empregador', '1', 'lista', 'Recife, Caruaru,Ceará', '2023-04-13 21:33:45', '2023-04-13 21:33:45'),
(25, 20, 'Foi realizada a notificação de acidente de trabalho no Sinan?', '1', 'opcao_unica', 'Sim,Não,Não sabe informar', '2023-04-13 21:35:04', '2023-04-13 21:35:04'),
(26, 20, 'Número da notificação no Sinan', '1', 'campo_aberto', '.', '2023-04-13 21:35:38', '2023-04-13 21:35:38'),
(27, 20, 'Situação do trabalhador no mercado de trabalho', '1', 'lista', 'Empregado registrado com carteira assinada,Empregado não registrado,Autônomo,Conta Própria,Servidor Público Estatutário,Servidor Público Celetista,Aposentado,Desempregado,Trabalho temporário,Cooperativado,Trabalhador', '2023-04-13 21:37:10', '2023-04-13 21:37:10'),
(28, 20, 'Local onde ocorreu o acidente', '1', 'lista', 'Domicílio,Empresa,Instalações de terceiros,Outros', '2023-04-13 21:39:14', '2023-04-13 21:39:14'),
(29, 20, 'Estado de ocorrência', '1', 'lista', 'Pernambuco, Ceará, Caruaru ,Garanhus ,  Paraná, Goias', '2023-04-13 21:42:06', '2023-04-13 21:42:06'),
(30, 20, 'Município de ocorrência', '1', 'lista', 'Abreu e Lima, Camaragibe, Carnaubeira da Penha, Custódia, Inajá, Parnamirim , Serra Talhada, Sertânia Tabira', '2023-04-13 21:45:51', '2023-04-13 21:45:51');

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(2, 'MONITOR', 'MONITOR', '2023-04-04 18:18:38', '2024-01-24 19:46:13'),
(3, 'GABINETE', 'GABINETE', '2023-04-04 18:33:46', '2024-01-24 19:48:38'),
(4, 'MOUSE', 'MOUSE', '2023-04-04 18:34:12', '2024-01-24 19:49:08'),
(5, 'ESTABILIZADOR', 'ESTABILIZADOR', '2023-04-04 18:34:55', '2024-01-24 19:50:33'),
(6, 'HD', 'HD', '2023-04-04 18:35:39', '2024-01-24 19:51:11'),
(7, 'MÉMORIA', 'MÉMORIA', '2023-04-20 13:25:42', '2024-01-24 19:51:50'),
(8, 'CMOS(bateria)', 'bateria', '2023-04-20 14:20:17', '2024-01-24 19:52:54'),
(9, 'SETOR', 'SETOR', '2023-04-20 16:28:14', '2024-01-24 19:53:23'),
(2, 'MONITOR', 'MONITOR', '2023-04-04 21:18:38', '2024-01-24 19:46:13'),
(3, 'GABINETE', 'GABINETE', '2023-04-04 21:33:46', '2024-01-24 19:48:38'),
(4, 'MOUSE', 'MOUSE', '2023-04-04 21:34:12', '2024-01-24 19:49:08'),
(5, 'ESTABILIZADOR', 'ESTABILIZADOR', '2023-04-04 21:34:55', '2024-01-24 19:50:33'),
(6, 'HD', 'HD', '2023-04-04 21:35:39', '2024-01-24 19:51:11'),
(7, 'MÉMORIA', 'MÉMORIA', '2023-04-20 16:25:42', '2024-01-24 19:51:50'),
(8, 'CMOS(bateria)', 'bateria', '2023-04-20 17:20:17', '2024-01-24 19:52:54'),
(9, 'SETOR', 'SETOR', '2023-04-20 19:28:14', '2024-01-24 19:53:23'),
(0, 'MONITOR', 'MONITOR', '2024-01-19 13:39:14', '2024-01-19 13:39:14');

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias_noticias`
--

CREATE TABLE `categorias_noticias` (
  `id` int(11) NOT NULL,
  `id_noticia` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categorias_noticias`
--

INSERT INTO `categorias_noticias` (`id`, `id_noticia`, `id_categoria`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 8, 5, '2023-04-04 17:00:03', '2023-04-04 17:00:03', 1),
(2, 9, 6, '2023-04-04 17:29:21', '2023-04-04 17:29:21', 1),
(3, 10, 6, '2023-04-04 18:07:33', '2023-04-04 18:07:33', 1),
(4, 11, 3, '2023-04-04 18:13:01', '2023-04-04 18:13:01', 1),
(5, 12, 6, '2023-04-20 10:14:05', '2023-04-20 10:14:05', 1),
(6, 13, 7, '2023-04-20 10:27:43', '2023-04-20 10:27:43', 1),
(7, 14, 4, '2023-04-20 10:34:35', '2023-04-20 10:34:35', 1),
(8, 15, 8, '2023-04-20 11:21:39', '2023-04-20 11:21:39', 1),
(9, 16, 6, '2023-04-20 13:21:25', '2023-04-20 13:21:25', 1),
(10, 17, 9, '2023-04-20 13:29:10', '2023-04-20 13:29:10', 1),
(11, 18, 7, '2023-04-24 20:11:57', '2023-04-24 20:11:57', 1),
(12, 19, 3, '2023-04-24 21:30:18', '2023-04-24 21:30:18', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `categoria_photos`
--

CREATE TABLE `categoria_photos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categoria_id` bigint(20) UNSIGNED NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `arquivo` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `contatos`
--

CREATE TABLE `contatos` (
  `id` int(11) NOT NULL,
  `nome` varchar(250) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `assunto` varchar(250) DEFAULT NULL,
  `observacoes` varchar(250) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `contatos`
--

INSERT INTO `contatos` (`id`, `nome`, `email`, `assunto`, `observacoes`, `created_at`, `updated_at`) VALUES
(1, 'roberto silva', 'sdsds', NULL, NULL, '2023-04-20 12:29:57', '2023-04-20 12:29:57'),
(2, 'Fausto silva', 'wladimiros@hotmail.com', NULL, NULL, '2023-04-20 12:32:38', '2023-04-20 12:32:38'),
(3, 'Fausto silva', 'wladimiros@hotmail.com', 'asassasasasa', 'run like the wind, so is the program', '2023-04-20 12:34:00', '2023-04-20 12:34:00'),
(4, 'Fausto silva', 'asasasa@hotmail.com', 'agravos', 'run like the wind, so is the program', '2023-04-20 12:34:22', '2023-04-20 12:34:22'),
(5, 'wladimir paulo', 'wladimiros@hotmail.com', 'dsdsd', 'Teste Ar', '2023-04-24 17:12:54', '2023-04-24 17:12:54'),
(6, 'wladimir paulo', 'wladimiros@hotmail.com', 'dsdsd', 'Teste Ar', '2023-04-24 17:13:17', '2023-04-24 17:13:17'),
(7, 'wladimir paulo', 'wladimiros@hotmail.com', 'dsdsd', 'Teste Ar', '2023-04-24 17:14:26', '2023-04-24 17:14:26'),
(8, 'wladimir paulo', 'wladimiros@hotmail.com', 'dsdsd', 'Teste Ar', '2023-04-24 17:15:19', '2023-04-24 17:15:19'),
(9, 'wladimir paulo', 'wladimiros@hotmail.com', 'dsdsd', 'Teste Ar', '2023-04-24 19:13:22', '2023-04-24 19:13:22'),
(10, NULL, NULL, NULL, NULL, '2023-04-24 19:43:39', '2023-04-24 19:43:39'),
(11, NULL, NULL, NULL, NULL, '2023-04-24 19:44:27', '2023-04-24 19:44:27'),
(12, NULL, NULL, NULL, NULL, '2023-04-24 19:46:04', '2023-04-24 19:46:04'),
(13, NULL, NULL, NULL, NULL, '2023-04-24 19:58:37', '2023-04-24 19:58:37'),
(14, NULL, NULL, NULL, NULL, '2023-04-24 20:09:14', '2023-04-24 20:09:14'),
(15, NULL, NULL, NULL, NULL, '2023-04-24 21:27:21', '2023-04-24 21:27:21'),
(16, NULL, NULL, NULL, NULL, '2023-04-24 21:28:46', '2023-04-24 21:28:46'),
(17, NULL, NULL, NULL, NULL, '2023-04-24 21:30:26', '2023-04-24 21:30:26'),
(18, NULL, NULL, NULL, NULL, '2023-04-24 21:31:40', '2023-04-24 21:31:40'),
(19, NULL, NULL, NULL, NULL, '2023-04-24 21:34:23', '2023-04-24 21:34:23'),
(20, NULL, NULL, NULL, NULL, '2023-04-24 21:34:48', '2023-04-24 21:34:48'),
(21, NULL, NULL, NULL, NULL, '2023-04-24 21:34:57', '2023-04-24 21:34:57'),
(22, NULL, NULL, NULL, NULL, '2023-04-24 21:35:50', '2023-04-24 21:35:50'),
(23, NULL, NULL, NULL, NULL, '2023-04-24 21:36:07', '2023-04-24 21:36:07'),
(24, NULL, NULL, NULL, NULL, '2023-04-24 21:59:36', '2023-04-24 21:59:36'),
(25, NULL, NULL, NULL, NULL, '2023-04-25 00:22:19', '2023-04-25 00:22:19'),
(26, NULL, NULL, NULL, NULL, '2023-04-25 11:49:13', '2023-04-25 11:49:13'),
(27, NULL, NULL, NULL, NULL, '2023-04-25 11:55:50', '2023-04-25 11:55:50'),
(28, NULL, NULL, NULL, NULL, '2023-04-25 12:03:29', '2023-04-25 12:03:29'),
(29, NULL, NULL, NULL, NULL, '2023-04-25 12:04:19', '2023-04-25 12:04:19'),
(30, NULL, NULL, NULL, NULL, '2023-04-25 12:05:51', '2023-04-25 12:05:51'),
(31, NULL, NULL, NULL, NULL, '2023-04-25 12:07:46', '2023-04-25 12:07:46'),
(32, NULL, NULL, NULL, NULL, '2023-04-25 12:10:48', '2023-04-25 12:10:48'),
(33, NULL, NULL, NULL, NULL, '2023-04-25 12:14:36', '2023-04-25 12:14:36'),
(34, NULL, NULL, NULL, NULL, '2023-04-25 12:15:27', '2023-04-25 12:15:27'),
(35, NULL, NULL, NULL, NULL, '2023-04-25 12:16:43', '2023-04-25 12:16:43'),
(36, NULL, NULL, NULL, NULL, '2023-04-25 12:17:26', '2023-04-25 12:17:26'),
(37, NULL, NULL, NULL, NULL, '2023-04-25 12:18:09', '2023-04-25 12:18:09'),
(38, NULL, NULL, NULL, NULL, '2023-04-25 13:19:31', '2023-04-25 13:19:31'),
(39, NULL, NULL, NULL, NULL, '2023-04-25 13:23:52', '2023-04-25 13:23:52'),
(40, NULL, NULL, NULL, NULL, '2023-04-25 13:27:30', '2023-04-25 13:27:30'),
(41, 'teste', 'tete', 'te', 'teg', '2023-04-25 13:27:47', '2023-04-25 13:27:47'),
(42, 'teste', 'tete', 'te', 'teg', '2023-04-25 13:28:13', '2023-04-25 13:28:13'),
(43, 'teste', 'tete', 'te', 'teg', '2023-04-25 13:29:47', '2023-04-25 13:29:47'),
(44, 'teste', 'tete', 'te', 'teg', '2023-04-25 13:29:56', '2023-04-25 13:29:56'),
(45, NULL, NULL, NULL, NULL, '2023-04-25 13:30:05', '2023-04-25 13:30:05'),
(46, NULL, NULL, NULL, NULL, '2023-04-25 13:30:27', '2023-04-25 13:30:27'),
(47, NULL, NULL, NULL, NULL, '2023-04-25 13:30:45', '2023-04-25 13:30:45'),
(48, NULL, NULL, NULL, NULL, '2023-04-25 13:30:49', '2023-04-25 13:30:49'),
(49, NULL, NULL, NULL, NULL, '2023-04-25 13:32:17', '2023-04-25 13:32:17'),
(50, NULL, NULL, NULL, NULL, '2023-04-25 13:32:27', '2023-04-25 13:32:27'),
(51, NULL, NULL, NULL, NULL, '2023-04-25 13:33:45', '2023-04-25 13:33:45'),
(52, NULL, NULL, NULL, NULL, '2023-04-25 13:34:14', '2023-04-25 13:34:14'),
(53, NULL, NULL, NULL, NULL, '2023-04-25 13:35:52', '2023-04-25 13:35:52'),
(54, NULL, NULL, NULL, NULL, '2023-04-25 13:35:59', '2023-04-25 13:35:59'),
(55, NULL, NULL, NULL, NULL, '2023-04-25 13:36:07', '2023-04-25 13:36:07'),
(56, NULL, NULL, NULL, NULL, '2023-04-25 13:43:28', '2023-04-25 13:43:28'),
(1, 'roberto silva', 'sdsds', NULL, NULL, '2023-04-20 15:29:57', '2023-04-20 15:29:57'),
(2, 'Fausto silva', 'wladimiros@hotmail.com', NULL, NULL, '2023-04-20 15:32:38', '2023-04-20 15:32:38'),
(3, 'Fausto silva', 'wladimiros@hotmail.com', 'asassasasasa', 'run like the wind, so is the program', '2023-04-20 15:34:00', '2023-04-20 15:34:00'),
(4, 'Fausto silva', 'asasasa@hotmail.com', 'agravos', 'run like the wind, so is the program', '2023-04-20 15:34:22', '2023-04-20 15:34:22'),
(5, 'wladimir paulo', 'wladimiros@hotmail.com', 'dsdsd', 'Teste Ar', '2023-04-24 20:12:54', '2023-04-24 20:12:54'),
(6, 'wladimir paulo', 'wladimiros@hotmail.com', 'dsdsd', 'Teste Ar', '2023-04-24 20:13:17', '2023-04-24 20:13:17'),
(7, 'wladimir paulo', 'wladimiros@hotmail.com', 'dsdsd', 'Teste Ar', '2023-04-24 20:14:26', '2023-04-24 20:14:26'),
(8, 'wladimir paulo', 'wladimiros@hotmail.com', 'dsdsd', 'Teste Ar', '2023-04-24 20:15:19', '2023-04-24 20:15:19'),
(9, 'wladimir paulo', 'wladimiros@hotmail.com', 'dsdsd', 'Teste Ar', '2023-04-24 22:13:22', '2023-04-24 22:13:22'),
(10, NULL, NULL, NULL, NULL, '2023-04-24 22:43:39', '2023-04-24 22:43:39'),
(11, NULL, NULL, NULL, NULL, '2023-04-24 22:44:27', '2023-04-24 22:44:27'),
(12, NULL, NULL, NULL, NULL, '2023-04-24 22:46:04', '2023-04-24 22:46:04'),
(13, NULL, NULL, NULL, NULL, '2023-04-24 22:58:37', '2023-04-24 22:58:37'),
(14, NULL, NULL, NULL, NULL, '2023-04-24 23:09:14', '2023-04-24 23:09:14'),
(15, NULL, NULL, NULL, NULL, '2023-04-25 00:27:21', '2023-04-25 00:27:21'),
(16, NULL, NULL, NULL, NULL, '2023-04-25 00:28:46', '2023-04-25 00:28:46'),
(17, NULL, NULL, NULL, NULL, '2023-04-25 00:30:26', '2023-04-25 00:30:26'),
(18, NULL, NULL, NULL, NULL, '2023-04-25 00:31:40', '2023-04-25 00:31:40'),
(19, NULL, NULL, NULL, NULL, '2023-04-25 00:34:23', '2023-04-25 00:34:23'),
(20, NULL, NULL, NULL, NULL, '2023-04-25 00:34:48', '2023-04-25 00:34:48'),
(21, NULL, NULL, NULL, NULL, '2023-04-25 00:34:57', '2023-04-25 00:34:57'),
(22, NULL, NULL, NULL, NULL, '2023-04-25 00:35:50', '2023-04-25 00:35:50'),
(23, NULL, NULL, NULL, NULL, '2023-04-25 00:36:07', '2023-04-25 00:36:07'),
(24, NULL, NULL, NULL, NULL, '2023-04-25 00:59:36', '2023-04-25 00:59:36'),
(25, NULL, NULL, NULL, NULL, '2023-04-25 03:22:19', '2023-04-25 03:22:19'),
(26, NULL, NULL, NULL, NULL, '2023-04-25 14:49:13', '2023-04-25 14:49:13'),
(27, NULL, NULL, NULL, NULL, '2023-04-25 14:55:50', '2023-04-25 14:55:50'),
(28, NULL, NULL, NULL, NULL, '2023-04-25 15:03:29', '2023-04-25 15:03:29'),
(29, NULL, NULL, NULL, NULL, '2023-04-25 15:04:19', '2023-04-25 15:04:19'),
(30, NULL, NULL, NULL, NULL, '2023-04-25 15:05:51', '2023-04-25 15:05:51'),
(31, NULL, NULL, NULL, NULL, '2023-04-25 15:07:46', '2023-04-25 15:07:46'),
(32, NULL, NULL, NULL, NULL, '2023-04-25 15:10:48', '2023-04-25 15:10:48'),
(33, NULL, NULL, NULL, NULL, '2023-04-25 15:14:36', '2023-04-25 15:14:36'),
(34, NULL, NULL, NULL, NULL, '2023-04-25 15:15:27', '2023-04-25 15:15:27'),
(35, NULL, NULL, NULL, NULL, '2023-04-25 15:16:43', '2023-04-25 15:16:43'),
(36, NULL, NULL, NULL, NULL, '2023-04-25 15:17:26', '2023-04-25 15:17:26'),
(37, NULL, NULL, NULL, NULL, '2023-04-25 15:18:09', '2023-04-25 15:18:09'),
(38, NULL, NULL, NULL, NULL, '2023-04-25 16:19:31', '2023-04-25 16:19:31'),
(39, NULL, NULL, NULL, NULL, '2023-04-25 16:23:52', '2023-04-25 16:23:52'),
(40, NULL, NULL, NULL, NULL, '2023-04-25 16:27:30', '2023-04-25 16:27:30'),
(41, 'teste', 'tete', 'te', 'teg', '2023-04-25 16:27:47', '2023-04-25 16:27:47'),
(42, 'teste', 'tete', 'te', 'teg', '2023-04-25 16:28:13', '2023-04-25 16:28:13'),
(43, 'teste', 'tete', 'te', 'teg', '2023-04-25 16:29:47', '2023-04-25 16:29:47'),
(44, 'teste', 'tete', 'te', 'teg', '2023-04-25 16:29:56', '2023-04-25 16:29:56'),
(45, NULL, NULL, NULL, NULL, '2023-04-25 16:30:05', '2023-04-25 16:30:05'),
(46, NULL, NULL, NULL, NULL, '2023-04-25 16:30:27', '2023-04-25 16:30:27'),
(47, NULL, NULL, NULL, NULL, '2023-04-25 16:30:45', '2023-04-25 16:30:45'),
(48, NULL, NULL, NULL, NULL, '2023-04-25 16:30:49', '2023-04-25 16:30:49'),
(49, NULL, NULL, NULL, NULL, '2023-04-25 16:32:17', '2023-04-25 16:32:17'),
(50, NULL, NULL, NULL, NULL, '2023-04-25 16:32:27', '2023-04-25 16:32:27'),
(51, NULL, NULL, NULL, NULL, '2023-04-25 16:33:45', '2023-04-25 16:33:45'),
(52, NULL, NULL, NULL, NULL, '2023-04-25 16:34:14', '2023-04-25 16:34:14'),
(53, NULL, NULL, NULL, NULL, '2023-04-25 16:35:52', '2023-04-25 16:35:52'),
(54, NULL, NULL, NULL, NULL, '2023-04-25 16:35:59', '2023-04-25 16:35:59'),
(55, NULL, NULL, NULL, NULL, '2023-04-25 16:36:07', '2023-04-25 16:36:07'),
(56, NULL, NULL, NULL, NULL, '2023-04-25 16:43:28', '2023-04-25 16:43:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `form_dinamico`
--

CREATE TABLE `form_dinamico` (
  `nome` varchar(50) NOT NULL,
  `cpf` varchar(50) NOT NULL,
  `cns` varchar(50) NOT NULL,
  `sexo` varchar(50) DEFAULT NULL,
  `raca` varchar(100) DEFAULT NULL,
  `comunidade` varchar(100) DEFAULT NULL,
  `nome_comunidade` varchar(250) DEFAULT NULL,
  `data_nascimento` varchar(100) DEFAULT NULL,
  `idade` varchar(100) DEFAULT NULL,
  `gestante` varchar(100) DEFAULT NULL,
  `nome_mae` varchar(100) DEFAULT NULL,
  `outro_pais_paciente` varchar(100) DEFAULT NULL,
  `municipio_residencia` varchar(100) DEFAULT NULL,
  `logradouro` varchar(100) DEFAULT NULL,
  `numero` varchar(100) DEFAULT NULL,
  `complemento` varchar(100) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `telefone_paciente` varchar(100) DEFAULT NULL,
  `profissional_seguranca_saude` varchar(100) DEFAULT NULL,
  `ocupacao_essencial` varchar(100) DEFAULT NULL,
  `estado_residencia` varchar(100) DEFAULT NULL,
  `cep` varchar(100) DEFAULT NULL,
  `orientacao_sexual` varchar(100) DEFAULT NULL,
  `identidade_genero` varchar(100) DEFAULT NULL,
  `profissional_saude` varchar(100) DEFAULT NULL,
  `serviço_publico` varchar(100) DEFAULT NULL,
  `contato_profissional` varchar(100) DEFAULT NULL,
  `srag` varchar(100) DEFAULT NULL,
  `especificacao_evento` varchar(100) DEFAULT NULL,
  `internado` varchar(100) DEFAULT NULL,
  `sintomatico` varchar(100) DEFAULT NULL,
  `morbidades_saude` varchar(100) DEFAULT NULL,
  `recebeu_vacina` varchar(100) DEFAULT NULL,
  `coleta` varchar(100) DEFAULT NULL,
  `realizou_tomografia` varchar(100) DEFAULT NULL,
  `nome_notificador` varchar(100) DEFAULT NULL,
  `setor_notificador` varchar(100) DEFAULT NULL,
  `unidade_notificadora` varchar(100) DEFAULT NULL,
  `contato_notificante` varchar(100) DEFAULT NULL,
  `email_notificante` varchar(100) DEFAULT NULL,
  `estado_notificacao` varchar(100) DEFAULT NULL,
  `municipio_notificacao` varchar(100) DEFAULT NULL,
  `id` int(11) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `form_dinamico`
--

INSERT INTO `form_dinamico` (`nome`, `cpf`, `cns`, `sexo`, `raca`, `comunidade`, `nome_comunidade`, `data_nascimento`, `idade`, `gestante`, `nome_mae`, `outro_pais_paciente`, `municipio_residencia`, `logradouro`, `numero`, `complemento`, `bairro`, `telefone_paciente`, `profissional_seguranca_saude`, `ocupacao_essencial`, `estado_residencia`, `cep`, `orientacao_sexual`, `identidade_genero`, `profissional_saude`, `serviço_publico`, `contato_profissional`, `srag`, `especificacao_evento`, `internado`, `sintomatico`, `morbidades_saude`, `recebeu_vacina`, `coleta`, `realizou_tomografia`, `nome_notificador`, `setor_notificador`, `unidade_notificadora`, `contato_notificante`, `email_notificante`, `estado_notificacao`, `municipio_notificacao`, `id`, `updated_at`, `created_at`) VALUES
('wladimir oliveira', '01067603433', '8285285228', NULL, 'Amarela', 'sim', '', '2023-03-28', '20', 'sim', 'wladimir oliveira', 'sim', 'recife', 'rua alpinopolis', '61', NULL, NULL, '81996984544', NULL, NULL, 'Acre', '53010-425', 'Não Declarado', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wladimir oliveira', 'recife', 'Bissexual', '81996984544', 'wladimiros@hotmail.com', 'Bissexual', 'recife', 1, '2023-03-03 20:25:04', '2023-03-03 20:25:04'),
('wladimir oliveira', '01067603433', '8285285228', 'F', 'Amarela', 'sim', '', '2023-03-07', '20', 'sim', 'wladimir oliveira', 'sim', NULL, 'rua alpinopolis', '61', NULL, 'janga', '81996984544', NULL, NULL, 'Acre', '53010-425', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wladimir oliveira', 'recife', 'Heterossexual', '81996984544', 'wladimiros@hotmail.com', 'Bissexual', 'recife', 2, '2023-03-07 12:15:29', '2023-03-07 12:15:29'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 3, '2023-03-07 20:55:39', '2023-03-07 20:55:39'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 4, '2023-03-07 20:57:08', '2023-03-07 20:57:08'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 5, '2023-03-07 20:58:21', '2023-03-07 20:58:21'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 6, '2023-03-07 21:06:13', '2023-03-07 21:06:13'),
('Arturgil Oliveira', '04507949467', '111', 'F', 'Branca', 'sim', '', '2023-03-10', '50', 'sim', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', NULL, '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Wladimir', 'tele local', 'Não se aplica', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 7, '2023-03-09 18:16:20', '2023-03-09 18:16:20'),
('Arturgil Oliveira', '04507949467', '111', 'F', 'Branca', 'sim', '', '2023-03-10', '50', 'sim', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', NULL, '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Wladimir', 'tele local', 'Não se aplica', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 8, '2023-03-09 18:18:51', '2023-03-09 18:18:51'),
('Arturgil Oliveira', '04507949467', '111', 'F', 'Branca', 'sim', '', '2023-03-10', '50', 'sim', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', NULL, '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Wladimir', 'tele local', 'Não se aplica', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 9, '2023-03-09 18:18:51', '2023-03-09 18:18:51'),
('adsfas', '43425433', '234234', 'F', 'Amarela', 'sim', '', '2023-03-09', '60', 'sim', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 10, '2023-03-09 20:14:18', '2023-03-09 20:14:18'),
('adsfas', '43425433', '234234', 'F', 'Amarela', 'sim', '', '2023-03-09', '60', 'sim', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 11, '2023-03-09 20:14:18', '2023-03-09 20:14:18'),
('Arturgil Oliveira', '04507949467', '4353', 'F', 'Branca', 'sim', '', '2023-03-09', '60', 'sim', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 12, '2023-03-09 20:18:16', '2023-03-09 20:18:16'),
('Maria do Carmo', '652.099.823', '222', 'Masculino', 'Indígena', 'sim', '', '2023-03-09', '60', 'nao', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'caxanga', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 13, '2023-03-09 20:22:41', '2023-03-09 20:22:41'),
('Arturgil Oliveira', '04507949467', '4353', 'Feminino', 'Indígena', 'sim', '', '2023-03-23', '60', 'nao', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '156', '3979', 'Caxangá', '81994623634', NULL, NULL, 'PE', '50800220', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'dasdfasf', 'CISAM MATERNIDADE', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 14, '2023-03-23 19:20:33', '2023-03-23 19:20:33'),
('Fausto silva', '04507949467', '23452354', 'Feminino', 'Amarela', 'sim', 'MORROQUIANOS', '2023-03-07', '60', 'sim', 'Luiza maria', 'sim', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'CISAM MATERNIDADE', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 15, '2023-03-23 19:38:38', '2023-03-23 19:38:38'),
('sdfasdfasf', '04507949467', '4353', 'Masculino', 'Preta', 'nao', NULL, '2023-03-24', 'wefwef', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Homossexual', 'Travesti', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'HOSPITAL DA RESTAURAÇÃO', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 16, '2023-03-30 19:58:46', '2023-03-30 19:58:46'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 17, '2023-03-30 20:04:53', '2023-03-30 20:04:53'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 18, '2023-03-30 20:07:38', '2023-03-30 20:07:38'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 19, '2023-03-30 20:13:15', '2023-03-30 20:13:15'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 20, '2023-03-30 20:13:51', '2023-03-30 20:13:51'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 21, '2023-03-30 20:15:05', '2023-03-30 20:15:05'),
('Arturgil Oliveira', '045.079.494-67', '4353', 'Feminino', 'Branca', 'nao', NULL, '2023-03-16', '3453', 'sim', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Heterossexual', 'Homem Transexual', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'HOSPITAL AGAMENON MAGALHÃES', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 22, '2023-03-30 20:17:14', '2023-03-30 20:17:14'),
('Arturgil Oliveira', '045.079.494-67', '111', 'Masculino', 'Amarela', 'nao', NULL, '2023-03-16', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Heterossexual', 'Homem Transexual', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'HOSPITAL BARÃO DE LUCENA', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 23, '2023-03-30 20:27:45', '2023-03-30 20:27:45'),
('Roberto luiz silva3', '01067603433', '8285285228', 'Masculino', 'Amarela', 'sim', 'MORROQUIANOS', '2023-04-11', '51', 'sim', 'Maria antonia santos oliveira', 'sim', 'Paulista', 'rua alpinopolis', '61', 'de 502/503 ao fim', 'Nossa Senhora da Conceição', '81996984544', NULL, NULL, 'PE', '53425010', 'Bissexual', 'Homem Transexual', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wladimir oliveira', 'recife', 'CISAM MATERNIDADE', '81996984544', 'wladimiros@hotmail.com', 'Pernambuco', 'recife', 24, '2023-04-20 14:46:07', '2023-04-20 14:46:07'),
('wladimir oliveira', '01067603433', '8285285228', NULL, 'Amarela', 'sim', '', '2023-03-28', '20', 'sim', 'wladimir oliveira', 'sim', 'recife', 'rua alpinopolis', '61', NULL, NULL, '81996984544', NULL, NULL, 'Acre', '53010-425', 'Não Declarado', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wladimir oliveira', 'recife', 'Bissexual', '81996984544', 'wladimiros@hotmail.com', 'Bissexual', 'recife', 1, '2023-03-03 23:25:04', '2023-03-03 23:25:04'),
('wladimir oliveira', '01067603433', '8285285228', 'F', 'Amarela', 'sim', '', '2023-03-07', '20', 'sim', 'wladimir oliveira', 'sim', NULL, 'rua alpinopolis', '61', NULL, 'janga', '81996984544', NULL, NULL, 'Acre', '53010-425', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wladimir oliveira', 'recife', 'Heterossexual', '81996984544', 'wladimiros@hotmail.com', 'Bissexual', 'recife', 2, '2023-03-07 15:15:29', '2023-03-07 15:15:29'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 3, '2023-03-07 23:55:39', '2023-03-07 23:55:39'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 4, '2023-03-07 23:57:08', '2023-03-07 23:57:08'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 5, '2023-03-07 23:58:21', '2023-03-07 23:58:21'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 6, '2023-03-08 00:06:13', '2023-03-08 00:06:13'),
('Arturgil Oliveira', '04507949467', '111', 'F', 'Branca', 'sim', '', '2023-03-10', '50', 'sim', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', NULL, '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Wladimir', 'tele local', 'Não se aplica', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 7, '2023-03-09 21:16:20', '2023-03-09 21:16:20'),
('Arturgil Oliveira', '04507949467', '111', 'F', 'Branca', 'sim', '', '2023-03-10', '50', 'sim', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', NULL, '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Wladimir', 'tele local', 'Não se aplica', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 8, '2023-03-09 21:18:51', '2023-03-09 21:18:51'),
('Arturgil Oliveira', '04507949467', '111', 'F', 'Branca', 'sim', '', '2023-03-10', '50', 'sim', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', NULL, '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Wladimir', 'tele local', 'Não se aplica', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 9, '2023-03-09 21:18:51', '2023-03-09 21:18:51'),
('adsfas', '43425433', '234234', 'F', 'Amarela', 'sim', '', '2023-03-09', '60', 'sim', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 10, '2023-03-09 23:14:18', '2023-03-09 23:14:18'),
('adsfas', '43425433', '234234', 'F', 'Amarela', 'sim', '', '2023-03-09', '60', 'sim', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 11, '2023-03-09 23:14:18', '2023-03-09 23:14:18'),
('Arturgil Oliveira', '04507949467', '4353', 'F', 'Branca', 'sim', '', '2023-03-09', '60', 'sim', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 12, '2023-03-09 23:18:16', '2023-03-09 23:18:16'),
('Maria do Carmo', '652.099.823', '222', 'Masculino', 'Indígena', 'sim', '', '2023-03-09', '60', 'nao', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'caxanga', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 13, '2023-03-09 23:22:41', '2023-03-09 23:22:41'),
('Arturgil Oliveira', '04507949467', '4353', 'Feminino', 'Indígena', 'sim', '', '2023-03-23', '60', 'nao', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '156', '3979', 'Caxangá', '81994623634', NULL, NULL, 'PE', '50800220', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'dasdfasf', 'CISAM MATERNIDADE', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 14, '2023-03-23 22:20:33', '2023-03-23 22:20:33'),
('Fausto silva', '04507949467', '23452354', 'Feminino', 'Amarela', 'sim', 'MORROQUIANOS', '2023-03-07', '60', 'sim', 'Luiza maria', 'sim', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'CISAM MATERNIDADE', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 15, '2023-03-23 22:38:38', '2023-03-23 22:38:38'),
('sdfasdfasf', '04507949467', '4353', 'Masculino', 'Preta', 'nao', NULL, '2023-03-24', 'wefwef', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Homossexual', 'Travesti', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'HOSPITAL DA RESTAURAÇÃO', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 16, '2023-03-30 22:58:46', '2023-03-30 22:58:46'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 17, '2023-03-30 23:04:53', '2023-03-30 23:04:53'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 18, '2023-03-30 23:07:38', '2023-03-30 23:07:38'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 19, '2023-03-30 23:13:15', '2023-03-30 23:13:15'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 20, '2023-03-30 23:13:51', '2023-03-30 23:13:51'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 21, '2023-03-30 23:15:05', '2023-03-30 23:15:05'),
('Arturgil Oliveira', '045.079.494-67', '4353', 'Feminino', 'Branca', 'nao', NULL, '2023-03-16', '3453', 'sim', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Heterossexual', 'Homem Transexual', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'HOSPITAL AGAMENON MAGALHÃES', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 22, '2023-03-30 23:17:14', '2023-03-30 23:17:14'),
('Arturgil Oliveira', '045.079.494-67', '111', 'Masculino', 'Amarela', 'nao', NULL, '2023-03-16', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Heterossexual', 'Homem Transexual', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'HOSPITAL BARÃO DE LUCENA', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 23, '2023-03-30 23:27:45', '2023-03-30 23:27:45'),
('Roberto luiz silva3', '01067603433', '8285285228', 'Masculino', 'Amarela', 'sim', 'MORROQUIANOS', '2023-04-11', '51', 'sim', 'Maria antonia santos oliveira', 'sim', 'Paulista', 'rua alpinopolis', '61', 'de 502/503 ao fim', 'Nossa Senhora da Conceição', '81996984544', NULL, NULL, 'PE', '53425010', 'Bissexual', 'Homem Transexual', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wladimir oliveira', 'recife', 'CISAM MATERNIDADE', '81996984544', 'wladimiros@hotmail.com', 'Pernambuco', 'recife', 24, '2023-04-20 17:46:07', '2023-04-20 17:46:07'),
('wladimir oliveira', '01067603433', '8285285228', NULL, 'Amarela', 'sim', '', '2023-03-28', '20', 'sim', 'wladimir oliveira', 'sim', 'recife', 'rua alpinopolis', '61', NULL, NULL, '81996984544', NULL, NULL, 'Acre', '53010-425', 'Não Declarado', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wladimir oliveira', 'recife', 'Bissexual', '81996984544', 'wladimiros@hotmail.com', 'Bissexual', 'recife', 1, '2023-03-03 23:25:04', '2023-03-03 23:25:04'),
('wladimir oliveira', '01067603433', '8285285228', 'F', 'Amarela', 'sim', '', '2023-03-07', '20', 'sim', 'wladimir oliveira', 'sim', NULL, 'rua alpinopolis', '61', NULL, 'janga', '81996984544', NULL, NULL, 'Acre', '53010-425', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wladimir oliveira', 'recife', 'Heterossexual', '81996984544', 'wladimiros@hotmail.com', 'Bissexual', 'recife', 2, '2023-03-07 15:15:29', '2023-03-07 15:15:29'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 3, '2023-03-07 23:55:39', '2023-03-07 23:55:39'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 4, '2023-03-07 23:57:08', '2023-03-07 23:57:08'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 5, '2023-03-07 23:58:21', '2023-03-07 23:58:21'),
('dfasfadf', '3413241234', 'wfwefwe', NULL, NULL, 'sim', '', '2023-03-07', 'wefwef', 'sim', 'wefwef', 'sim', 'weff', 'wefwff', 'wefwf', 'wefw', 'we', '23424234', NULL, NULL, 'Amazonas', '3423424', 'Homossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '23424234', 'asdfsdfsdf', 'Heterossexual', 'asdfasdfa', 'asfdasdf', 'Bissexual', 'rwaefsadfaf', 6, '2023-03-08 00:06:13', '2023-03-08 00:06:13'),
('Arturgil Oliveira', '04507949467', '111', 'F', 'Branca', 'sim', '', '2023-03-10', '50', 'sim', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', NULL, '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Wladimir', 'tele local', 'Não se aplica', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 7, '2023-03-09 21:16:20', '2023-03-09 21:16:20'),
('Arturgil Oliveira', '04507949467', '111', 'F', 'Branca', 'sim', '', '2023-03-10', '50', 'sim', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', NULL, '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Wladimir', 'tele local', 'Não se aplica', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 8, '2023-03-09 21:18:51', '2023-03-09 21:18:51'),
('Arturgil Oliveira', '04507949467', '111', 'F', 'Branca', 'sim', '', '2023-03-10', '50', 'sim', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', NULL, '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Wladimir', 'tele local', 'Não se aplica', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 9, '2023-03-09 21:18:51', '2023-03-09 21:18:51'),
('adsfas', '43425433', '234234', 'F', 'Amarela', 'sim', '', '2023-03-09', '60', 'sim', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 10, '2023-03-09 23:14:18', '2023-03-09 23:14:18'),
('adsfas', '43425433', '234234', 'F', 'Amarela', 'sim', '', '2023-03-09', '60', 'sim', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 11, '2023-03-09 23:14:18', '2023-03-09 23:14:18'),
('Arturgil Oliveira', '04507949467', '4353', 'F', 'Branca', 'sim', '', '2023-03-09', '60', 'sim', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 12, '2023-03-09 23:18:16', '2023-03-09 23:18:16'),
('Maria do Carmo', '652.099.823', '222', 'Masculino', 'Indígena', 'sim', '', '2023-03-09', '60', 'nao', 'Arturgil Oliveira', 'sim', 'Recife', 'Rua Barão de São Francisco', '3979', '3979', 'caxanga', '81994623634', NULL, NULL, 'Pernambuco', '54767415', 'Heterossexual', 'Mulher Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'Bissexual', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 13, '2023-03-09 23:22:41', '2023-03-09 23:22:41'),
('Arturgil Oliveira', '04507949467', '4353', 'Feminino', 'Indígena', 'sim', '', '2023-03-23', '60', 'nao', 'Maria', 'sim', 'Recife', 'Rua Barão de São Francisco', '156', '3979', 'Caxangá', '81994623634', NULL, NULL, 'PE', '50800220', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'dasdfasf', 'CISAM MATERNIDADE', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 14, '2023-03-23 22:20:33', '2023-03-23 22:20:33'),
('Fausto silva', '04507949467', '23452354', 'Feminino', 'Amarela', 'sim', 'MORROQUIANOS', '2023-03-07', '60', 'sim', 'Luiza maria', 'sim', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'CISAM MATERNIDADE', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 15, '2023-03-23 22:38:38', '2023-03-23 22:38:38'),
('sdfasdfasf', '04507949467', '4353', 'Masculino', 'Preta', 'nao', NULL, '2023-03-24', 'wefwef', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Homossexual', 'Travesti', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'tele local', 'HOSPITAL DA RESTAURAÇÃO', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 16, '2023-03-30 22:58:46', '2023-03-30 22:58:46'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 17, '2023-03-30 23:04:53', '2023-03-30 23:04:53'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 18, '2023-03-30 23:07:38', '2023-03-30 23:07:38'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 19, '2023-03-30 23:13:15', '2023-03-30 23:13:15'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 20, '2023-03-30 23:13:51', '2023-03-30 23:13:51'),
('adsfasfdasdf', '045.079.494-67', '222', 'Feminino', 'Branca', 'nao', NULL, '2023-03-30', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', NULL, 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Bissexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'CISAM MATERNIDADE', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 21, '2023-03-30 23:15:05', '2023-03-30 23:15:05'),
('Arturgil Oliveira', '045.079.494-67', '4353', 'Feminino', 'Branca', 'nao', NULL, '2023-03-16', '3453', 'sim', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Heterossexual', 'Homem Transexual', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'HOSPITAL AGAMENON MAGALHÃES', '81994623634', 'artur@gmail.com', 'Pernambuco', 'Camaragibe', 22, '2023-03-30 23:17:14', '2023-03-30 23:17:14'),
('Arturgil Oliveira', '045.079.494-67', '111', 'Masculino', 'Amarela', 'nao', NULL, '2023-03-16', '3453', 'nao', 'Arturgil Oliveira', 'nao', 'Camaragibe', 'Rua Barão de São Francisco', '3979', '3979', 'Santa Mônica', '81994623634', NULL, NULL, 'PE', '54767415', 'Heterossexual', 'Homem Transexual', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Arturgil Oliveira', 'NOtificadorrrr', 'HOSPITAL BARÃO DE LUCENA', '81994623634', 'asfdasdf', 'Pernambuco', 'Camaragibe', 23, '2023-03-30 23:27:45', '2023-03-30 23:27:45'),
('Roberto luiz silva3', '01067603433', '8285285228', 'Masculino', 'Amarela', 'sim', 'MORROQUIANOS', '2023-04-11', '51', 'sim', 'Maria antonia santos oliveira', 'sim', 'Paulista', 'rua alpinopolis', '61', 'de 502/503 ao fim', 'Nossa Senhora da Conceição', '81996984544', NULL, NULL, 'PE', '53425010', 'Bissexual', 'Homem Transexual', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wladimir oliveira', 'recife', 'CISAM MATERNIDADE', '81996984544', 'wladimiros@hotmail.com', 'Pernambuco', 'recife', 24, '2023-04-20 17:46:07', '2023-04-20 17:46:07'),
('Enesto neto rosa', '010.676.034-33', 'asdsdasdsdsd', 'Masculino', 'Branca', 'nao', NULL, '2023-10-17', '29', 'sim', 'vania maria', 'sim', 'Paulista', 'rua alpinopolis', '61', 'de 502/503 ao fim', 'Nossa Senhora da Conceição', '81996984544', NULL, NULL, 'PE', '53425010', 'Heterossexual', 'Homem Cisgênero', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'wladimir oliveira', 'recife', 'HOSPITAL GERAL MATERNO INFANTIL UNIMED - HGMI', '81996984544', 'wladimiros@hotmail.com', 'Pernambuco', 'recife', 0, '2023-10-18 02:00:44', '2023-10-18 02:00:44');

-- --------------------------------------------------------

--
-- Estrutura para tabela `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2020_04_18_154154_create_permissions_table', 1),
(5, '2020_05_06_155219_create_roles_table', 1),
(6, '2020_05_06_163536_create_role_user_table', 1),
(7, '2021_06_14_114144_create_noticias_table', 1),
(8, '2021_06_14_114314_create_noticia_photos_table', 1),
(9, '2022_08_16_150000_create_categorias_table', 1),
(10, '2022_08_16_150001_create_categoria_photos_table', 1),
(11, '2022_08_16_150003_create_agravo_table', 1),
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2020_04_18_154154_create_permissions_table', 1),
(5, '2020_05_06_155219_create_roles_table', 1),
(6, '2020_05_06_163536_create_role_user_table', 1),
(7, '2021_06_14_114144_create_noticias_table', 1),
(8, '2021_06_14_114314_create_noticia_photos_table', 1),
(9, '2022_08_16_150000_create_categorias_table', 1),
(10, '2022_08_16_150001_create_categoria_photos_table', 1),
(11, '2022_08_16_150003_create_agravo_table', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `noticias`
--

CREATE TABLE `noticias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `text` longtext NOT NULL,
  `author_id` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `noticias`
--

INSERT INTO `noticias` (`id`, `title`, `description`, `text`, `author_id`, `created_at`, `updated_at`) VALUES
(0, 'Monitor-HP', 'Monitor-HP', '<p>&nbsp;Monitor, de 19 \' de marca hp<img src=\"data:image/jpeg;base64,UklGRnBYAABXRUJQVlA4IGRYAABwPAOdASqwBLAEPm02l0ikIyomI9KIuUANiWlu7+QmG/G46PKkK4a9dZJTRyT0RfHVCP/qj9WGsv3NPkegZ3B8h/9voC+W/b/madyevruM//HIv+b/xvoNfkX9W/Wn1opwXSqVjyz5L/VC/4Ppfko/zgISY2vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG14xuhBtNGxYRCusQD0MwhmEMwhmEMwhmEMwhmEMwhmEMwhmEMwhmEMwhWwL4sZ84qtyE6uZRIXA5oHSwPmf8rWLiFqJMRYI6vuxVbW1teNrxteNrxteNrxteNrxteNrxteNrxteNrxteNrckP9kwT/m4dY43br7j4DxKLspxyBZnaktBSp/2iBHel/jz80u0diAehmEMwhmEMwhmEMwhmEMwhmEMwhmEMwhmD5kAfx783z5kXy2X9SefM36CvJY3qkW/sQlclxsv5DKm4EwmDUVGU6ZhDMIZhDMIZhDMIZhDMIZhDMIZhDMIZhDL/ALZ8LjG2//5QVetK2I6gVxrXKxkOPTWmiYWV4X3EWFtn9iNr3e9RkIXN+IgGPyBWIjNVNPlYunnb1ZGfu820zbXja8bXja8bXja8bXja8bXja8bXja2V0auS/3+g5n9JX6IYF9c93Adt1il5/AFpBJUPJefV+1nU/M2/w4Id4qOwMoejJvA60AGU8KoyrdrybO7tX5ierP1Z+rP1Z+rP1Z+rP1Z+rP1Z+rP1Z+csJ1nwVO+dy+log7dp7q5nffoB9hJlKCroKyn7ooL+DNTS7kjdj4zHL+nHPgUb2ya8Or3x/Yit0Kcc0bzTgQiMPvC1oDZ50y0zbXja8bXja8bXja8bXja8bXja8bOluB1F/ffH8i3EXANJ/94e6nSIOEXgjx93bIghJTjVL+DcyBxMnrxBsK3gKSMipjRmG/f9plT7cmUlgydOWERJJbAk9+iwYGKKXGIB6GYQzCGYQzCGYQzCGYQzCGU2pTA2D7I0Mz1YQ80iB2/Y6/5iMyopvK9Epzh4p/1I5cU7BlT9dnKDoD4fM/TO0jpATtifyJRe0x0sTXbdLl0CEcPiL5TJfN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\" data-filename=\"monitor_hp_19_5.jpg\" style=\"width: 1200px;\"></p>', '1', '2024-01-19 14:17:01', '2024-03-07 17:40:54');
INSERT INTO `noticias` (`id`, `title`, `description`, `text`, `author_id`, `created_at`, `updated_at`) VALUES
(0, 'DATEN', 'DATEN', '<p>&nbsp;Monitor, de 19 \' de marca hp<img src=\"data:image/jpeg;base64,UklGRnBYAABXRUJQVlA4IGRYAABwPAOdASqwBLAEPm02l0ikIyomI9KIuUANiWlu7+QmG/G46PKkK4a9dZJTRyT0RfHVCP/qj9WGsv3NPkegZ3B8h/9voC+W/b/madyevruM//HIv+b/xvoNfkX9W/Wn1opwXSqVjyz5L/VC/4Ppfko/zgISY2vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG142vG14xuhBtNGxYRCusQD0MwhmEMwhmEMwhmEMwhmEMwhmEMwhmEMwhmEMwhWwL4sZ84qtyE6uZRIXA5oHSwPmf8rWLiFqJMRYI6vuxVbW1teNrxteNrxteNrxteNrxteNrxteNrxteNrxteNrckP9kwT/m4dY43br7j4DxKLspxyBZnaktBSp/2iBHel/jz80u0diAehmEMwhmEMwhmEMwhmEMwhmEMwhmEMwhmD5kAfx783z5kXy2X9SefM36CvJY3qkW/sQlclxsv5DKm4EwmDUVGU6ZhDMIZhDMIZhDMIZhDMIZhDMIZhDMIZhDL/ALZ8LjG2//5QVetK2I6gVxrXKxkOPTWmiYWV4X3EWFtn9iNr3e9RkIXN+IgGPyBWIjNVNPlYunnb1ZGfu820zbXja8bXja8bXja8bXja8bXja8bXja2V0auS/3+g5n9JX6IYF9c93Adt1il5/AFpBJUPJefV+1nU/M2/w4Id4qOwMoejJvA60AGU8KoyrdrybO7tX5ierP1Z+rP1Z+rP1Z+rP1Z+rP1Z+rP1Z+csJ1nwVO+dy+log7dp7q5nffoB9hJlKCroKyn7ooL+DNTS7kjdj4zHL+nHPgUb2ya8Or3x/Yit0Kcc0bzTgQiMPvC1oDZ50y0zbXja8bXja8bXja8bXja8bXja8bOluB1F/ffH8i3EXANJ/94e6nSIOEXgjx93bIghJTjVL+DcyBxMnrxBsK3gKSMipjRmG/f9plT7cmUlgydOWERJJbAk9+iwYGKKXGIB6GYQzCGYQzCGYQzCGYQzCGU2pTA2D7I0Mz1YQ80iB2/Y6/5iMyopvK9Epzh4p/1I5cU7BlT9dnKDoD4fM/TO0jpATtifyJRe0x0sTXbdLl0CEcPiL5TJfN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\" data-filename=\"monitor_hp_19_5.jpg\" style=\"width: 1200px;\"></p>', '1', '2024-01-24 20:15:06', '2024-03-07 17:40:54');

-- --------------------------------------------------------

--
-- Estrutura para tabela `noticia_photos`
--

CREATE TABLE `noticia_photos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `noticias_id` bigint(20) UNSIGNED NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `arquivo` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'usuarios', 'Acessar crud users', '2022-12-27 21:20:30', '2022-12-27 21:20:30'),
(2, 'relatorios', 'Acessar crud users', '2022-12-27 21:20:30', '2022-12-27 21:20:30'),
(3, 'noticias', 'Acessar crud users', '2022-12-27 21:20:30', '2022-12-27 21:20:30'),
(4, 'categorias', 'Acessar crud users', '2022-12-27 21:20:30', '2022-12-27 21:20:30');

-- --------------------------------------------------------

--
-- Estrutura para tabela `permission_role`
--

CREATE TABLE `permission_role` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `permission_role`
--

INSERT INTO `permission_role` (`id`, `permission_id`, `role_id`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 3),
(4, 4, 4);

-- --------------------------------------------------------

--
-- Estrutura para tabela `resultados_dinamicos`
--

CREATE TABLE `resultados_dinamicos` (
  `id_agravo` bigint(20) UNSIGNED NOT NULL,
  `id_campo_customizado` bigint(20) UNSIGNED NOT NULL,
  `id` int(11) NOT NULL,
  `resposta` varchar(50) NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `id_formulario_dinamico` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `resultados_dinamicos`
--

INSERT INTO `resultados_dinamicos` (`id_agravo`, `id_campo_customizado`, `id`, `resposta`, `updated_at`, `created_at`, `id_formulario_dinamico`) VALUES
(7, 8, 1, 'Dor na face', '2023-03-09 15:18:51', '2023-03-09 15:18:51', 8),
(7, 9, 2, '14/03/2023', '2023-03-09 15:18:51', '2023-03-09 15:18:51', 8),
(7, 10, 3, 'Intermediaria', '2023-03-09 15:18:51', '2023-03-09 15:18:51', 8),
(7, 12, 4, 'Normais', '2023-03-09 15:18:51', '2023-03-09 15:18:51', 8),
(7, 13, 5, 'Português', '2023-03-09 15:18:51', '2023-03-09 15:18:51', 8),
(7, 14, 6, 'PAOOOO', '2023-03-09 15:18:51', '2023-03-09 15:18:51', 8),
(7, 15, 7, '30/03/2023', '2023-03-09 15:18:51', '2023-03-09 15:18:51', 8),
(7, 8, 8, 'Febre', '2023-03-09 17:14:18', '2023-03-09 17:14:18', 10),
(7, 9, 9, '20/03/2023', '2023-03-09 17:14:18', '2023-03-09 17:14:18', 10),
(7, 10, 10, 'Inicial', '2023-03-09 17:14:18', '2023-03-09 17:14:18', 10),
(7, 12, 11, 'Aumentados', '2023-03-09 17:14:18', '2023-03-09 17:14:18', 10),
(7, 13, 12, 'Getúlio Vargas', '2023-03-09 17:14:18', '2023-03-09 17:14:18', 10),
(7, 14, 13, 'Cafe', '2023-03-09 17:14:18', '2023-03-09 17:14:18', 10),
(7, 15, 14, '13/03/2023', '2023-03-09 17:14:18', '2023-03-09 17:14:18', 10),
(7, 16, 15, 'Walad', '2023-03-09 17:14:18', '2023-03-09 17:14:18', 10),
(7, 8, 16, 'Aumento do volume das glândulas salivares', '2023-03-09 17:18:16', '2023-03-09 17:18:16', 12),
(7, 9, 17, '21/03/2023', '2023-03-09 17:18:16', '2023-03-09 17:18:16', 12),
(7, 10, 18, 'Pós Sintomas', '2023-03-09 17:18:16', '2023-03-09 17:18:16', 12),
(7, 12, 19, 'Normais', '2023-03-09 17:18:16', '2023-03-09 17:18:16', 12),
(7, 13, 20, 'Barão de Lucena', '2023-03-09 17:18:16', '2023-03-09 17:18:16', 12),
(7, 14, 21, 'Cafe', '2023-03-09 17:18:16', '2023-03-09 17:18:16', 12),
(7, 15, 22, '30/03/2023', '2023-03-09 17:18:16', '2023-03-09 17:18:16', 12),
(7, 16, 23, 'Bruno', '2023-03-09 17:18:16', '2023-03-09 17:18:16', 12),
(7, 8, 24, 'Febre', '2023-03-09 17:22:41', '2023-03-09 17:22:41', 13),
(7, 9, 25, '13/03/2023', '2023-03-09 17:22:41', '2023-03-09 17:22:41', 13),
(7, 10, 26, 'Intermediaria', '2023-03-09 17:22:41', '2023-03-09 17:22:41', 13),
(7, 12, 27, 'Aumentados', '2023-03-09 17:22:41', '2023-03-09 17:22:41', 13),
(7, 13, 28, 'Barão de Lucena', '2023-03-09 17:22:41', '2023-03-09 17:22:41', 13),
(7, 14, 29, 'Cafe', '2023-03-09 17:22:41', '2023-03-09 17:22:41', 13),
(7, 15, 30, '31/03/2023', '2023-03-09 17:22:41', '2023-03-09 17:22:41', 13),
(7, 16, 31, 'JOSE', '2023-03-09 17:22:41', '2023-03-09 17:22:41', 13),
(19, 8, 32, 'Febre', '2023-03-23 16:20:33', '2023-03-23 16:20:33', 14),
(7, 9, 33, '01/03/2023', '2023-03-23 16:20:33', '2023-03-23 16:20:33', 14),
(7, 10, 34, 'Pós Sintomas', '2023-03-23 16:20:33', '2023-03-23 16:20:33', 14),
(7, 12, 35, 'Normais', '2023-03-23 16:20:33', '2023-03-23 16:20:33', 14),
(7, 13, 36, 'Restauração', '2023-03-23 16:20:33', '2023-03-23 16:20:33', 14),
(7, 14, 37, 'Cafe', '2023-03-23 16:20:33', '2023-03-23 16:20:33', 14),
(13, 15, 38, '31/03/2023', '2023-03-23 16:20:33', '2023-03-23 16:20:33', 14),
(13, 16, 39, 'Wldmir', '2023-03-23 16:20:33', '2023-03-23 16:20:33', 14),
(13, 8, 40, 'Febre', '2023-03-23 16:38:38', '2023-03-23 16:38:38', 15),
(13, 9, 41, '07/03/2023', '2023-03-23 16:38:38', '2023-03-23 16:38:38', 15),
(15, 10, 42, 'Pós Sintomas', '2023-03-23 16:38:38', '2023-03-23 16:38:38', 15),
(15, 12, 43, 'Normais', '2023-03-23 16:38:38', '2023-03-23 16:38:38', 15),
(15, 13, 44, 'Restauração', '2023-03-23 16:38:38', '2023-03-23 16:38:38', 15),
(15, 14, 45, 'Cafe', '2023-03-23 16:38:38', '2023-03-23 16:38:38', 15),
(7, 15, 46, '15/03/2023', '2023-03-23 16:38:38', '2023-03-23 16:38:38', 15),
(11, 16, 47, 'JOSE', '2023-03-23 16:38:38', '2023-03-23 16:38:38', 15),
(11, 8, 48, 'Febre', '2023-03-30 17:17:14', '2023-03-30 17:17:14', 22),
(11, 9, 49, '21/03/2023', '2023-03-30 17:17:14', '2023-03-30 17:17:14', 22),
(11, 10, 50, 'Final', '2023-03-30 17:17:14', '2023-03-30 17:17:14', 22),
(11, 12, 51, 'Aumentados', '2023-03-30 17:17:14', '2023-03-30 17:17:14', 22),
(11, 13, 52, 'Restauração, Getúlio Vargas, Barão de Lucena', '2023-03-30 17:17:14', '2023-03-30 17:17:14', 22),
(11, 14, 53, 'PAOOOO', '2023-03-30 17:17:14', '2023-03-30 17:17:14', 22),
(12, 15, 54, '20/03/2023', '2023-03-30 17:17:14', '2023-03-30 17:17:14', 22),
(12, 16, 55, 'Bruno', '2023-03-30 17:17:14', '2023-03-30 17:17:14', 22),
(12, 8, 56, 'Dor na face', '2023-03-30 17:27:45', '2023-03-30 17:27:45', 23),
(12, 9, 57, '22/03/2023', '2023-03-30 17:27:45', '2023-03-30 17:27:45', 23),
(12, 10, 58, 'Inicial, Intermediaria, Final', '2023-03-30 17:27:45', '2023-03-30 17:27:45', 23),
(10, 12, 59, 'Normais', '2023-03-30 17:27:45', '2023-03-30 17:27:45', 23),
(10, 13, 60, 'Restauração, Getúlio Vargas', '2023-03-30 17:27:45', '2023-03-30 17:27:45', 23),
(9, 14, 61, 'PAOOOO', '2023-03-30 17:27:45', '2023-03-30 17:27:45', 23),
(9, 15, 62, '29/03/2023', '2023-03-30 17:27:45', '2023-03-30 17:27:45', 23),
(9, 16, 63, 'JOSE', '2023-03-30 17:27:45', '2023-03-30 17:27:45', 23),
(20, 17, 64, 'Caso', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 18, 65, '19/04/2023', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 19, 66, 'Sim', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 20, 67, '18/04/2023', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 21, 68, 'Restauração', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 22, 69, 'Típico', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 23, 70, 'Emprel', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 24, 71, 'Caruaru', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 25, 72, 'Sim', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 26, 73, '7846540134', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 27, 74, 'Empregado registrado com carteira assinada', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 28, 75, 'Domicílio', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 29, 76, 'Pernambuco', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(20, 30, 77, 'Abreu e Lima', '2023-04-20 11:46:07', '2023-04-20 11:46:07', 24),
(9, 3, 78, 'Aumento do volume das glândulas salivares', '2023-10-17 23:00:44', '2023-10-17 23:00:44', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'usuarios', 'Acessar crud users', '2022-12-27 21:20:30', '2022-12-27 21:20:30'),
(2, 'relatorios', 'Acessar crud users', '2022-12-27 21:20:30', '2022-12-27 21:20:30'),
(3, 'noticias', 'Acessar crud users', '2022-12-27 21:20:30', '2022-12-27 21:20:30'),
(4, 'categorias', 'Acessar crud users', '2022-12-27 21:20:30', '2022-12-27 21:20:30');

-- --------------------------------------------------------

--
-- Estrutura para tabela `role_user`
--

CREATE TABLE `role_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@admin.com', NULL, '$2y$10$pgVYcAxUXU/lVpJqTo9OYu0UP5s9lwpzXY/vNU4AbWTk1W/5dROzy', NULL, '2022-12-27 21:20:30', '2022-12-27 21:20:30');

-- --------------------------------------------------------
-- Cleanup: remove duplicate ids and fix id sequences
-- --------------------------------------------------------

DELETE a1 FROM agravos a1
JOIN agravos a2
  ON a1.id = a2.id
 AND a1.created_at > a2.created_at;

DELETE c1 FROM campos_customizados c1
JOIN campos_customizados c2
  ON c1.id = c2.id
 AND c1.created_at > c2.created_at;

DELETE c1 FROM categorias c1
JOIN categorias c2
  ON c1.id = c2.id
 AND c1.created_at > c2.created_at;

DELETE cn1 FROM categorias_noticias cn1
JOIN categorias_noticias cn2
  ON cn1.id = cn2.id
 AND cn1.created_at > cn2.created_at;

DELETE ct1 FROM contatos ct1
JOIN contatos ct2
  ON ct1.id = ct2.id
 AND ct1.created_at > ct2.created_at;

DELETE f1 FROM form_dinamico f1
JOIN form_dinamico f2
  ON f1.id = f2.id
 AND f1.created_at > f2.created_at;

CREATE TABLE `migrations_tmp` LIKE `migrations`;
INSERT INTO `migrations_tmp` SELECT DISTINCT * FROM `migrations`;
DROP TABLE `migrations`;
RENAME TABLE `migrations_tmp` TO `migrations`;

UPDATE categorias
  SET id = 10
WHERE id = 0;

UPDATE categorias_noticias
  SET id = 13
WHERE id = 0
  AND created_at = '2024-01-19 11:17:01';

UPDATE categorias_noticias
  SET id = 14
WHERE id = 0
  AND created_at = '2024-01-24 17:15:06';

DELETE FROM categorias_noticias
WHERE id_noticia = 0
   OR id_categoria = 0;

UPDATE noticias
  SET id = 1
WHERE id = 0
  AND created_at = '2024-01-19 14:17:01';

UPDATE noticias
  SET id = 2
WHERE id = 0
  AND created_at = '2024-01-24 20:15:06';

UPDATE form_dinamico
  SET id = 25
WHERE id = 0
  AND created_at = '2023-10-18 02:00:44';

UPDATE resultados_dinamicos
  SET id_formulario_dinamico = 25
WHERE id_formulario_dinamico = 0;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `agravos`
--
ALTER TABLE `agravos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `campos_customizados`
--
ALTER TABLE `campos_customizados`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `categorias_noticias`
--
ALTER TABLE `categorias_noticias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `contatos`
--
ALTER TABLE `contatos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `form_dinamico`
--
ALTER TABLE `form_dinamico`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `noticias`
--
ALTER TABLE `noticias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `categoria_photos`
--
ALTER TABLE `categoria_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_photos_categoria_id_foreign` (`categoria_id`);

--
-- Índices de tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Índices de tabela `noticia_photos`
--
ALTER TABLE `noticia_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `noticia_photos_noticias_id_foreign` (`noticias_id`);

--
-- Índices de tabela `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Índices de tabela `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`);

--
-- Índices de tabela `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`id`),
  ADD KEY `permission_role_permission_id_foreign` (`permission_id`),
  ADD KEY `permission_role_role_id_foreign` (`role_id`);

--
-- Índices de tabela `resultados_dinamicos`
--
ALTER TABLE `resultados_dinamicos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_id_agravo` (`id_agravo`),
  ADD KEY `fk_id_campo_customizado` (`id_campo_customizado`),
  ADD KEY `fk_id_resultados_dinamicos` (`id_formulario_dinamico`);

--
-- Índices de tabela `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Índices de tabela `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_user_role_id_foreign` (`role_id`),
  ADD KEY `role_user_user_id_foreign` (`user_id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

-- AUTO_INCREMENT de tabela `agravos`
--
ALTER TABLE `agravos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

-- AUTO_INCREMENT de tabela `campos_customizados`
--
ALTER TABLE `campos_customizados`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

-- AUTO_INCREMENT de tabela `categorias_noticias`
--
ALTER TABLE `categorias_noticias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

-- AUTO_INCREMENT de tabela `contatos`
--
ALTER TABLE `contatos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

-- AUTO_INCREMENT de tabela `form_dinamico`
--
ALTER TABLE `form_dinamico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

-- AUTO_INCREMENT de tabela `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

-- AUTO_INCREMENT de tabela `noticias`
--
ALTER TABLE `noticias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `categoria_photos`
--
ALTER TABLE `categoria_photos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `noticia_photos`
--
ALTER TABLE `noticia_photos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `permission_role`
--
ALTER TABLE `permission_role`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `resultados_dinamicos`
--
ALTER TABLE `resultados_dinamicos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT de tabela `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `role_user`
--
ALTER TABLE `role_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
