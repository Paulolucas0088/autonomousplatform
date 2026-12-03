-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 01/09/2025 às 19:09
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
-- Banco de dados: `propaganda_site`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `ads`
--

CREATE TABLE `ads` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `ads`
--

INSERT INTO `ads` (`id`, `user_id`, `title`, `content`, `category`, `phone`, `created_at`, `email`, `link`) VALUES
(67, 51, '', 'teste', NULL, NULL, '2025-08-21 16:08:02', NULL, ''),
(68, 50, '', 'admin', NULL, NULL, '2025-08-21 16:10:08', NULL, 'https://www.youtube.com/'),
(69, 50, '', 'ff', NULL, NULL, '2025-08-27 18:09:18', NULL, ''),
(70, 57, '', 'n me bani', NULL, NULL, '2025-08-28 16:27:14', NULL, '');

-- --------------------------------------------------------

--
-- Estrutura para tabela `avaliacoes`
--

CREATE TABLE `avaliacoes` (
  `id` int(11) NOT NULL,
  `avaliador_id` int(11) NOT NULL,
  `avaliado_id` int(11) NOT NULL,
  `nota` tinyint(1) NOT NULL CHECK (`nota` between 1 and 5),
  `comentario` text DEFAULT NULL,
  `data_avaliacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `avaliacoes`
--

INSERT INTO `avaliacoes` (`id`, `avaliador_id`, `avaliado_id`, `nota`, `comentario`, `data_avaliacao`) VALUES
(1, 50, 51, 3, 'vc é só um teste', '2025-08-13 17:03:10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `denuncias_perfil`
--

CREATE TABLE `denuncias_perfil` (
  `id` int(11) NOT NULL,
  `denunciante_id` int(11) NOT NULL,
  `denunciado_id` int(11) NOT NULL,
  `motivo` enum('conteudo_inadequado','perfil_falso','spam','comportamento_abusivo','outro') NOT NULL,
  `descricao` text DEFAULT NULL,
  `data_denuncia` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pendente','analise','resolvida') NOT NULL DEFAULT 'pendente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `denuncias_perfil`
--

INSERT INTO `denuncias_perfil` (`id`, `denunciante_id`, `denunciado_id`, `motivo`, `descricao`, `data_denuncia`, `status`) VALUES
(1, 50, 51, 'conteudo_inadequado', '', '2025-08-20 16:53:57', 'pendente');

-- --------------------------------------------------------

--
-- Estrutura para tabela `mensagens`
--

CREATE TABLE `mensagens` (
  `id` int(11) NOT NULL,
  `servico_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `sent_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `mensagens`
--

INSERT INTO `mensagens` (`id`, `servico_id`, `sender_id`, `receiver_id`, `message`, `sent_at`) VALUES
(1, 7, 52, 51, 'gvf', '2025-06-04 07:53:37'),
(2, 3, 51, 51, 'hg', '2025-06-04 07:54:21'),
(3, 2, 51, 50, 'yt', '2025-06-04 07:54:39'),
(4, 8, 52, 50, 'oi admin', '2025-06-04 08:05:45'),
(5, 8, 52, 50, 'opa', '2025-06-04 12:45:13');

-- --------------------------------------------------------

--
-- Estrutura para tabela `perfil`
--

CREATE TABLE `perfil` (
  `nome` varchar(50) DEFAULT NULL,
  `biografia` varchar(200) DEFAULT NULL,
  `localizacao` varchar(50) DEFAULT NULL,
  `idioma` enum('Portugues','Ingles','Espanhol') DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `pagamento` enum('Pix','Paypal','Transferencia','Outros') DEFAULT NULL,
  `moeda` enum('BRL','USD','EUR') DEFAULT NULL,
  `disponivel` enum('44 horas','45 horas','46 horas','47 horas','48 horas','49 horas','50 horas','51 horas','52 horas','53 horas','54 horas','55 horas','56 horas') DEFAULT NULL,
  `users_id` int(11) DEFAULT NULL,
  `telefone` varchar(13) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `perfil`
--

INSERT INTO `perfil` (`nome`, `biografia`, `localizacao`, `idioma`, `email`, `pagamento`, `moeda`, `disponivel`, `users_id`, `telefone`, `foto_perfil`) VALUES
(' admin', 'jgfg', 'hjhj', 'Portugues', 'tecinfopaulolucasparreiras@gmail.com', 'Pix', 'BRL', '44 horas', 50, '3182983104', 'profile_50_1756746462.webp'),
('teste', 'só um teste', 'teste,teste', 'Portugues', 'teste@gmail.com', 'Pix', 'BRL', '44 horas', 51, '3197075923', 'uploads/cj'),
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 52, NULL, NULL),
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 53, NULL, NULL),
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 54, NULL, NULL),
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 56, NULL, NULL),
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 57, NULL, NULL),
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 58, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `servicos_aceitos`
--

CREATE TABLE `servicos_aceitos` (
  `id` int(11) NOT NULL,
  `ad_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `freelancer_id` int(11) NOT NULL,
  `data_aceitacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `servicos_aceitos`
--

INSERT INTO `servicos_aceitos` (`id`, `ad_id`, `user_id`, `freelancer_id`, `data_aceitacao`) VALUES
(18, 68, 51, 50, '2025-08-27 16:48:53'),
(19, 67, 50, 51, '2025-08-27 17:56:32'),
(20, 70, 50, 57, '2025-09-01 16:21:23');

-- --------------------------------------------------------

--
-- Estrutura para tabela `servicos_recusados`
--

CREATE TABLE `servicos_recusados` (
  `id` int(11) NOT NULL,
  `ad_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `data_recusa` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `servicos_recusados`
--

INSERT INTO `servicos_recusados` (`id`, `ad_id`, `user_id`, `data_recusa`) VALUES
(27, 67, 50, '2025-08-27 17:59:40');

-- --------------------------------------------------------

--
-- Estrutura para tabela `suporte_mensagens`
--

CREATE TABLE `suporte_mensagens` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `assunto` varchar(100) NOT NULL,
  `mensagem` text NOT NULL,
  `data_envio` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('pendente','respondido','resolvido') NOT NULL DEFAULT 'pendente',
  `resposta` text DEFAULT NULL,
  `data_resposta` datetime DEFAULT NULL,
  `admin_respondeu_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `suporte_mensagens`
--

INSERT INTO `suporte_mensagens` (`id`, `user_id`, `nome`, `email`, `assunto`, `mensagem`, `data_envio`, `status`, `resposta`, `data_resposta`, `admin_respondeu_id`) VALUES
(7, 50, 'admin', 'tecinfopaulolucasparreiras@gmail.com', 'f', 'f', '0000-00-00 00:00:00', 'pendente', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `typing_status`
--

CREATE TABLE `typing_status` (
  `servico_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_typing` tinyint(1) NOT NULL DEFAULT 0,
  `last_update` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `typing_status`
--

INSERT INTO `typing_status` (`servico_id`, `user_id`, `is_typing`, `last_update`) VALUES
(2, 51, 1, '2025-06-04 07:54:40'),
(3, 51, 1, '2025-06-04 07:54:22'),
(7, 52, 1, '2025-06-04 07:53:38'),
(8, 52, 1, '2025-06-04 12:45:13');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('ativo','banido') DEFAULT 'ativo',
  `foto_perfil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `status`, `foto_perfil`) VALUES
(39, 'u', '$2y$10$cVm0kq1beHYZVZ.Q7QDHEuP2yh7YVmTkFdlYWzNADh07zp3x3Dph2', 'ativo', NULL),
(40, 'uuuuuu', '$2y$10$cDRGM7NB3mzkszUe1HFHi.ygpGMvetwIsshjVgeimPFe5s.jhq1cy', 'ativo', NULL),
(44, 'gg', '$2y$10$Fbj2D9vfHEIs0nhw0FxptelB1gPqiVf7NI76Vh..cQzJrwoJ2OU4a', 'ativo', NULL),
(47, 'hh', 'hh', 'ativo', NULL),
(48, 'jj', 'jj', 'ativo', NULL),
(50, 'admin', '$2y$10$nw35VAhmm8NBeP4yf3NGc.Tae9sm26JWfSH7BHOnKx0qGF3lsSBTy', 'ativo', NULL),
(51, 'teste1', '$2y$10$9ZJYrSn8IKJTMai63KE2TOSWEy051hI8/1c8qzgUoCjgg9vpWaISO', 'ativo', NULL),
(52, 'loh', '$2y$10$JkRAqCInDTbZjRcyzUQ5QONCUz/M4Jby7af7/1/4kmNouto/0J.Im', 'ativo', NULL),
(53, 'pldecria', '$2y$10$zO0TqhBGTy2zNlRIOwfVYeEp1L7bFjscNRkq9uYldL24KYxkQSC5S', 'ativo', NULL),
(54, 'ronaldo', '$2y$10$Y45oSXMPKFi0k/mTxc/qEuPRUp6mU6Qu1xIsL.Xmq1JWmMlBKtOla', 'ativo', NULL),
(56, '1', '$2y$10$vGeOOLqpF8LXr2077WVjY.jAebEGjaGNQh6c75Ni10/PiTE0p6jWO', 'ativo', NULL),
(57, 'teste2', '$2y$10$75t5zJgemUCXYsvAd3zNo.o49JjjxoersjJfXCiC7fXjMZlf8yceK', 'banido', NULL),
(58, 'me bane', '$2y$10$t038ncAskKDW7VwjXFAl2.U5nhyC5v1mNcdfnRYZmSg0OXl/.nxze', 'banido', NULL);

--
-- Acionadores `users`
--
DELIMITER $$
CREATE TRIGGER `after_user_insert` AFTER INSERT ON `users` FOR EACH ROW BEGIN
    INSERT INTO perfil (users_id) VALUES (NEW.id);
END
$$
DELIMITER ;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `ads`
--
ALTER TABLE `ads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Índices de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `avaliador_id` (`avaliador_id`),
  ADD KEY `avaliado_id` (`avaliado_id`);

--
-- Índices de tabela `denuncias_perfil`
--
ALTER TABLE `denuncias_perfil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `denunciante_id` (`denunciante_id`),
  ADD KEY `denunciado_id` (`denunciado_id`);

--
-- Índices de tabela `mensagens`
--
ALTER TABLE `mensagens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Índices de tabela `perfil`
--
ALTER TABLE `perfil`
  ADD UNIQUE KEY `users_id` (`users_id`);

--
-- Índices de tabela `servicos_aceitos`
--
ALTER TABLE `servicos_aceitos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ad_id` (`ad_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `freelancer_id` (`freelancer_id`);

--
-- Índices de tabela `servicos_recusados`
--
ALTER TABLE `servicos_recusados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ad_id` (`ad_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Índices de tabela `suporte_mensagens`
--
ALTER TABLE `suporte_mensagens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `admin_respondeu_id` (`admin_respondeu_id`);

--
-- Índices de tabela `typing_status`
--
ALTER TABLE `typing_status`
  ADD PRIMARY KEY (`servico_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `ads`
--
ALTER TABLE `ads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `denuncias_perfil`
--
ALTER TABLE `denuncias_perfil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `mensagens`
--
ALTER TABLE `mensagens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `servicos_aceitos`
--
ALTER TABLE `servicos_aceitos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `servicos_recusados`
--
ALTER TABLE `servicos_recusados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de tabela `suporte_mensagens`
--
ALTER TABLE `suporte_mensagens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `ads`
--
ALTER TABLE `ads`
  ADD CONSTRAINT `ads_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Restrições para tabelas `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD CONSTRAINT `avaliacoes_ibfk_1` FOREIGN KEY (`avaliador_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `avaliacoes_ibfk_2` FOREIGN KEY (`avaliado_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `denuncias_perfil`
--
ALTER TABLE `denuncias_perfil`
  ADD CONSTRAINT `denuncias_perfil_ibfk_1` FOREIGN KEY (`denunciante_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `denuncias_perfil_ibfk_2` FOREIGN KEY (`denunciado_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `mensagens`
--
ALTER TABLE `mensagens`
  ADD CONSTRAINT `mensagens_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `mensagens_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);

--
-- Restrições para tabelas `perfil`
--
ALTER TABLE `perfil`
  ADD CONSTRAINT `perfil_ibfk_1` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Restrições para tabelas `servicos_aceitos`
--
ALTER TABLE `servicos_aceitos`
  ADD CONSTRAINT `servicos_aceitos_ibfk_1` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `servicos_aceitos_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `servicos_aceitos_ibfk_3` FOREIGN KEY (`freelancer_id`) REFERENCES `users` (`id`);

--
-- Restrições para tabelas `servicos_recusados`
--
ALTER TABLE `servicos_recusados`
  ADD CONSTRAINT `servicos_recusados_ibfk_1` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `servicos_recusados_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `suporte_mensagens`
--
ALTER TABLE `suporte_mensagens`
  ADD CONSTRAINT `suporte_mensagens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `suporte_mensagens_ibfk_2` FOREIGN KEY (`admin_respondeu_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `typing_status`
--
ALTER TABLE `typing_status`
  ADD CONSTRAINT `typing_status_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
