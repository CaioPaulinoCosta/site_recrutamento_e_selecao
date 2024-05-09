-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 07/07/2023 às 01:32
-- Versão do servidor: 10.4.28-MariaDB
-- Versão do PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `patriciapaulino_rh`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `applications`
--

CREATE TABLE `applications` (
  `id` smallint(11) UNSIGNED NOT NULL,
  `candidate_name` varchar(250) NOT NULL,
  `candidate_lastname` varchar(250) NOT NULL,
  `candidate_birthday` varchar(250) NOT NULL,
  `candidate_gender` varchar(250) NOT NULL,
  `candidate_phone` varchar(250) NOT NULL,
  `candidate_marial_status` varchar(250) NOT NULL,
  `candidate_rg` varchar(250) NOT NULL,
  `candidate_cpf` varchar(250) NOT NULL,
  `candidate_state` varchar(250) NOT NULL,
  `candidate_city` varchar(250) NOT NULL,
  `candidate_adress` varchar(250) NOT NULL,
  `experience1_company` varchar(250) DEFAULT NULL,
  `experience1_role` varchar(250) DEFAULT NULL,
  `experience1_status` varchar(250) DEFAULT NULL,
  `experience1_start_month` varchar(250) DEFAULT NULL,
  `experience1_start_year` varchar(250) DEFAULT NULL,
  `experience1_end_month` varchar(250) DEFAULT NULL,
  `experience1_end_year` varchar(250) DEFAULT NULL,
  `experience1_description` varchar(250) DEFAULT NULL,
  `experience2_company` varchar(250) DEFAULT NULL,
  `experience2_role` varchar(250) DEFAULT NULL,
  `experience2_status` varchar(250) DEFAULT NULL,
  `experience2_start_month` varchar(250) DEFAULT NULL,
  `experience2_start_year` varchar(250) DEFAULT NULL,
  `experience2_end_month` varchar(250) DEFAULT NULL,
  `experience2_end_year` varchar(250) DEFAULT NULL,
  `experience2_description` varchar(250) DEFAULT NULL,
  `experience3_company` varchar(250) DEFAULT NULL,
  `experience3_role` varchar(250) DEFAULT NULL,
  `experience3_status` varchar(250) DEFAULT NULL,
  `experience3_start_month` varchar(250) DEFAULT NULL,
  `experience3_start_year` varchar(250) DEFAULT NULL,
  `experience3_end_month` varchar(250) DEFAULT NULL,
  `experience3_end_year` varchar(250) DEFAULT NULL,
  `experience3_description` varchar(250) DEFAULT NULL,
  `curriculum_name` varchar(250) DEFAULT NULL,
  `curriculum_content` longtext DEFAULT NULL,
  `jobs_id` smallint(5) UNSIGNED DEFAULT NULL,
  `users_id` smallint(5) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `applications`
--

INSERT INTO `applications` (`id`, `candidate_name`, `candidate_lastname`, `candidate_birthday`, `candidate_gender`, `candidate_phone`, `candidate_marial_status`, `candidate_rg`, `candidate_cpf`, `candidate_state`, `candidate_city`, `candidate_adress`, `experience1_company`, `experience1_role`, `experience1_status`, `experience1_start_month`, `experience1_start_year`, `experience1_end_month`, `experience1_end_year`, `experience1_description`, `experience2_company`, `experience2_role`, `experience2_status`, `experience2_start_month`, `experience2_start_year`, `experience2_end_month`, `experience2_end_year`, `experience2_description`, `experience3_company`, `experience3_role`, `experience3_status`, `experience3_start_month`, `experience3_start_year`, `experience3_end_month`, `experience3_end_year`, `experience3_description`, `curriculum_name`, `curriculum_content`, `jobs_id`, `users_id`) VALUES
(8, 'Caioo', 'Paulinoo', '2005-06-23', '2005-06-23', '(14)99904-5424', 'Solteiro(a)', '57.413.366-5', '468.095.858-85', 'SP', 'Ourinhos', 'Rua João Claudino do Nascimento - 144 - Jardim Flamboyant.', 'Leal Service Facilities', 'Desenvolvedor WEB', 'Em-Andamento', 'Janeiro', '2023', NULL, NULL, '', '2P Facilities', 'Design gráfico', NULL, 'Janeiro', '2020', 'Julho', '2022', '', '', '', NULL, '', '', '', '', '', NULL, NULL, 20, 1),
(9, 'Caio', 'Paulino', '2005-06-23', '2005-06-23', '(14)99904-5424', 'Solteiro(a)', '57.413.366-5', '468.095.858-85', 'SP', 'Ourinhos', 'Rua João Claudino do Nascimento - 144 - Jardim Flamboyant.', 'Leal Service Facilities', 'Desenvolvedor WEB', 'Em-Andamento', 'Janeiro', '2023', NULL, NULL, '', '2P Facilities', 'Design gráfico', NULL, 'Janeiro', '2020', 'Julho', '2022', '', '', '', NULL, '', '', '', '', '', NULL, NULL, 22, 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_id` (`jobs_id`),
  ADD KEY `users_id` (`users_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `applications`
--
ALTER TABLE `applications`
  MODIFY `id` smallint(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`jobs_id`) REFERENCES `jobs` (`id`),
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
