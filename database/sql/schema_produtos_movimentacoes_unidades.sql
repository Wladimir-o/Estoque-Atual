-- Script de criacao das tabelas: produtos, movimentacoes e unidades
-- Mantem a tabela categorias existente

SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS `produtos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_categoria` bigint UNSIGNED NOT NULL,
  `nome` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `descricao` text COLLATE utf8mb4_general_ci NULL,
  `numero_tombamento` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `produtos_id_categoria_index` (`id_categoria`),
  KEY `produtos_user_id_index` (`user_id`),
  CONSTRAINT `produtos_id_categoria_fk` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `produtos_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `unidades` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `movimentacoes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_produto` bigint UNSIGNED NOT NULL,
  `id_unidade` bigint UNSIGNED NOT NULL,
  `tipo` enum('entrada','saida') COLLATE utf8mb4_general_ci NOT NULL,
  `numero_sei` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `descricao` text COLLATE utf8mb4_general_ci NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `movimentacoes_id_produto_index` (`id_produto`),
  KEY `movimentacoes_id_unidade_index` (`id_unidade`),
  KEY `movimentacoes_user_id_index` (`user_id`),
  CONSTRAINT `movimentacoes_id_produto_fk` FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `movimentacoes_id_unidade_fk` FOREIGN KEY (`id_unidade`) REFERENCES `unidades` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `movimentacoes_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS=1;
