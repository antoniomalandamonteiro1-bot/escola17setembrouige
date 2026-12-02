-- Base de Dados: escola17_db
-- Colégio 17 de Setembro (Uíge) - Plataforma de Estudo & Tutor IA
CREATE DATABASE IF NOT EXISTS `escola17_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `escola17_db`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `mensagens`;
DROP TABLE IF EXISTS `conversas`;
DROP TABLE IF EXISTS `tentativas_quiz`;
DROP TABLE IF EXISTS `perguntas`;
DROP TABLE IF EXISTS `quizzes`;
DROP TABLE IF EXISTS `progresso_alunos`;
DROP TABLE IF EXISTS `favoritos`;
DROP TABLE IF EXISTS `provas_anteriores`;
DROP TABLE IF EXISTS `glossario`;
DROP TABLE IF EXISTS `aulas`;
DROP TABLE IF EXISTS `unidades`;
DROP TABLE IF EXISTS `disciplinas`;
DROP TABLE IF EXISTS `classes`;
DROP TABLE IF EXISTS `areas`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `areas` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nome` VARCHAR(100) NOT NULL,
    `descricao` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `classes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nome` VARCHAR(60) NOT NULL,
    `nivel` VARCHAR(60) NOT NULL DEFAULT 'II Ciclo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nome` VARCHAR(120) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'professor', 'aluno') NOT NULL DEFAULT 'aluno',
    `classe_id` INT UNSIGNED NULL,
    `area_id` INT UNSIGNED NULL,
    `ativo` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_users_classe` FOREIGN KEY (`classe_id`) REFERENCES `classes`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_users_area` FOREIGN KEY (`area_id`) REFERENCES `areas`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `disciplinas` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `codigo` VARCHAR(20) NOT NULL UNIQUE,
    `nome` VARCHAR(120) NOT NULL,
    `descricao` TEXT NULL,
    `classe_id` INT UNSIGNED NULL,
    `area_id` INT UNSIGNED NULL,
    `cor_destaque` VARCHAR(20) DEFAULT '#1d4ed8',
    `icone` VARCHAR(60) DEFAULT 'book',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_disc_classe` FOREIGN KEY (`classe_id`) REFERENCES `classes`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_disc_area` FOREIGN KEY (`area_id`) REFERENCES `areas`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `unidades` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `disciplina_id` INT UNSIGNED NOT NULL,
    `numero` INT UNSIGNED NOT NULL DEFAULT 1,
    `titulo` VARCHAR(160) NOT NULL,
    `resumo` TEXT NULL,
    CONSTRAINT `fk_unid_disc` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `aulas` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `disciplina_id` INT UNSIGNED NOT NULL,
    `unidade_id` INT UNSIGNED NULL,
    `professor_id` INT UNSIGNED NULL,
    `titulo` VARCHAR(180) NOT NULL,
    `resumo` VARCHAR(255) NULL,
    `conteudo` LONGTEXT NOT NULL,
    `duracao_min` INT UNSIGNED DEFAULT 30,
    `ordem` INT UNSIGNED DEFAULT 1,
    `publicada` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_aula_disc` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_aula_unid` FOREIGN KEY (`unidade_id`) REFERENCES `unidades`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_aula_prof` FOREIGN KEY (`professor_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quizzes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `disciplina_id` INT UNSIGNED NOT NULL,
    `aula_id` INT UNSIGNED NULL,
    `titulo` VARCHAR(160) NOT NULL,
    `descricao` TEXT NULL,
    `tempo_limite_min` INT UNSIGNED DEFAULT 15,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_quiz_disc` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_quiz_aula` FOREIGN KEY (`aula_id`) REFERENCES `aulas`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `perguntas` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `quiz_id` INT UNSIGNED NOT NULL,
    `enunciado` TEXT NOT NULL,
    `opcao_a` VARCHAR(255) NOT NULL,
    `opcao_b` VARCHAR(255) NOT NULL,
    `opcao_c` VARCHAR(255) NOT NULL,
    `opcao_d` VARCHAR(255) NOT NULL,
    `correta` ENUM('A', 'B', 'C', 'D') NOT NULL,
    `explicacao` TEXT NULL,
    CONSTRAINT `fk_perg_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tentativas_quiz` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `quiz_id` INT UNSIGNED NOT NULL,
    `pontuacao` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `acertos` INT UNSIGNED NOT NULL DEFAULT 0,
    `total_perguntas` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_tent_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_tent_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `progresso_alunos` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `aula_id` INT UNSIGNED NOT NULL,
    `concluida` TINYINT(1) NOT NULL DEFAULT 1,
    `percentagem` TINYINT UNSIGNED NOT NULL DEFAULT 100,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_user_aula` (`user_id`, `aula_id`),
    CONSTRAINT `fk_prog_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_prog_aula` FOREIGN KEY (`aula_id`) REFERENCES `aulas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `favoritos` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `aula_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_fav_user_aula` (`user_id`, `aula_id`),
    CONSTRAINT `fk_fav_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_fav_aula` FOREIGN KEY (`aula_id`) REFERENCES `aulas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `provas_anteriores` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `disciplina_id` INT UNSIGNED NOT NULL,
    `titulo` VARCHAR(160) NOT NULL,
    `ano_letivo` VARCHAR(20) NOT NULL,
    `trimestre` VARCHAR(30) NOT NULL,
    `conteudo_resumo` TEXT NULL,
    `arquivo_url` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_prova_disc` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `glossario` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `disciplina_id` INT UNSIGNED NULL,
    `termo` VARCHAR(120) NOT NULL,
    `definicao` TEXT NOT NULL,
    CONSTRAINT `fk_gloss_disc` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `conversas` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `disciplina_id` INT UNSIGNED NULL,
    `titulo` VARCHAR(160) NOT NULL DEFAULT 'Sessão de Estudo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_conv_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_conv_disc` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mensagens` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `conversa_id` INT UNSIGNED NOT NULL,
    `remetente` ENUM('user', 'assistant') NOT NULL,
    `conteudo` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_msg_conv` FOREIGN KEY (`conversa_id`) REFERENCES `conversas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
