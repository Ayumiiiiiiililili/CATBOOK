-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30/10/2025 às 03:35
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
-- Banco de dados: `banco`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `avaliacoes`
--

CREATE TABLE `avaliacoes` (
  `id_avaliacao` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `av_avaliacao` int(11) DEFAULT NULL CHECK (`av_avaliacao` between 1 and 5),
  `av_comentario` text DEFAULT NULL,
  `av_data_avaliacao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `cli_nome` varchar(200) NOT NULL,
  `cli_cpf` char(11) NOT NULL,
  `cli_telefone` int(11) NOT NULL,
  `cli_biografia` varchar(50) NOT NULL,
  `cli_email` varchar(200) NOT NULL,
  `cli_cidade` varchar(30) DEFAULT NULL,
  `cli_instagram` varchar(30) DEFAULT NULL,
  `cli_datanasc` date DEFAULT NULL,
  `cli_profissao` varchar(50) DEFAULT NULL,
  `cli_senha` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `cli_nome`, `cli_cpf`, `cli_telefone`, `cli_biografia`, `cli_email`, `cli_cidade`, `cli_instagram`, `cli_datanasc`, `cli_profissao`, `cli_senha`) VALUES
(1, 'manu', '11111111111', 2147483647, 'ddd', 'manu@gmail.com', 'Presidente Prudente', '', '2007-04-12', NULL, 'manu123'),
(2, 'ayumi', '56789009876', 2147483647, 'oie', 'ayumi@gmail.com', 'Presidente Prudente', NULL, '2009-08-09', NULL, 'ayumi123');

-- --------------------------------------------------------

--
-- Estrutura para tabela `favoritos`
--

CREATE TABLE `favoritos` (
  `id_favorito` int(10) UNSIGNED NOT NULL,
  `id_cliente` int(10) UNSIGNED NOT NULL,
  `id_livro` int(10) UNSIGNED NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `favoritos`
--

INSERT INTO `favoritos` (`id_favorito`, `id_cliente`, `id_livro`, `criado_em`) VALUES
(1, 2, 2, '2025-10-30 02:11:37'),
(2, 2, 3, '2025-10-30 02:19:52');

-- --------------------------------------------------------

--
-- Estrutura para tabela `livros`
--

CREATE TABLE `livros` (
  `id_livro` int(11) NOT NULL,
  `li_titulo` varchar(255) NOT NULL,
  `li_sinopse` text DEFAULT NULL,
  `li_genero` varchar(50) DEFAULT NULL,
  `li_quantidade_paginas` int(11) DEFAULT NULL,
  `li_editora` varchar(50) NOT NULL,
  `li_data_publicacao` date DEFAULT NULL,
  `li_cidade` varchar(50) DEFAULT NULL,
  `li_capa` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `livros`
--

INSERT INTO `livros` (`id_livro`, `li_titulo`, `li_sinopse`, `li_genero`, `li_quantidade_paginas`, `li_editora`, `li_data_publicacao`, `li_cidade`, `li_capa`) VALUES
(1, 'A Metamorfose', 'A Metamorfose, escrita pelo autor austro-húngaro Franz Kafka, é uma novela que narra a bizarra transformação do caixeiro-viajante Gregor Samsa. Um dia, ao acordar, Gregor se vê metamorfoseado em um enorme inseto.\r\n\r\nA história explora temas profundos como alienação, solidão e incomunicabilidade humana. A narrativa, escrita de forma direta e quase burocrática, cativa leitores de várias gerações. Os personagens, como os pais de Gregor e sua irmã, refletem as complexidades das relações familiares diante dessa estranha metamorfose.\r\n\r\nA Metamorfose é uma reflexão sobre a condição humana, que ressoa através das gerações, deixando uma marca indelével na literatura e na cultura contemporânea. É uma jornada emocional e intelectual que convida o leitor a questionar a própria identidade e a natureza da existência.', 'ficção', 300, '0', '2025-10-24', 'n sei', NULL),
(2, 'Dicionario', 'dicionario', 'Cientifico', 678, '0', '2009-08-09', 'pre', NULL),
(3, 'aserdgh', 'werfghnbm', 'Ação', 2345, '0', '1009-08-09', 'qwesdfv', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `livrosfavoritos`
--

CREATE TABLE `livrosfavoritos` (
  `id_favorito` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `lifav_data` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD PRIMARY KEY (`id_avaliacao`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Índices de tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `cli_email` (`cli_email`);

--
-- Índices de tabela `favoritos`
--
ALTER TABLE `favoritos`
  ADD PRIMARY KEY (`id_favorito`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_livro` (`id_livro`);

--
-- Índices de tabela `livros`
--
ALTER TABLE `livros`
  ADD PRIMARY KEY (`id_livro`);

--
-- Índices de tabela `livrosfavoritos`
--
ALTER TABLE `livrosfavoritos`
  ADD PRIMARY KEY (`id_favorito`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  MODIFY `id_avaliacao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `favoritos`
--
ALTER TABLE `favoritos`
  MODIFY `id_favorito` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `livros`
--
ALTER TABLE `livros`
  MODIFY `id_livro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `livrosfavoritos`
--
ALTER TABLE `livrosfavoritos`
  MODIFY `id_favorito` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD CONSTRAINT `avaliacoes_ibfk_2` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);

--
-- Restrições para tabelas `livrosfavoritos`
--
ALTER TABLE `livrosfavoritos`
  ADD CONSTRAINT `livrosfavoritos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
