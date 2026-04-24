-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 22/04/2026 às 21:42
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
-- Banco de dados: `db_teto_seguro`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `idcategoria` int(11) NOT NULL,
  `categoria` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`idcategoria`, `categoria`) VALUES
(1, 'Casa'),
(2, 'Apartamento'),
(3, 'Terreno'),
(4, 'Comercial');

-- --------------------------------------------------------

--
-- Estrutura para tabela `configuracoes`
--

CREATE TABLE `configuracoes` (
  `id` int(11) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email_contato` varchar(100) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `configuracoes`
--

INSERT INTO `configuracoes` (`id`, `telefone`, `email_contato`, `endereco`, `whatsapp`) VALUES
(1, '(13) 3851-0000', 'contato@tetoseguro.com.br', 'Rua Exemplo, 123 - Centro, Jacupiranga/SP', '13996361540');

-- --------------------------------------------------------

--
-- Estrutura para tabela `fotos_imovel`
--

CREATE TABLE `fotos_imovel` (
  `idfoto` int(11) NOT NULL,
  `idimovel` int(11) NOT NULL,
  `arquivo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `fotos_imovel`
--

INSERT INTO `fotos_imovel` (`idfoto`, `idimovel`, `arquivo`) VALUES
(2, 6, '1776796004_casa4.jpg'),
(3, 6, '1776796004_casa3.jpg'),
(6, 6, '1776884401_casa5.jpg'),
(7, 6, '1776884401_casa4.jpg'),
(8, 6, '1776884401_casa3.jpg'),
(9, 6, '1776884401_casa2.jpg'),
(10, 6, '1776884401_casa1.jpg');

-- --------------------------------------------------------

--
-- Estrutura para tabela `imoveis`
--

CREATE TABLE `imoveis` (
  `idimovel` int(11) NOT NULL,
  `idcategoria` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `foto` varchar(100) NOT NULL,
  `metragem` int(11) NOT NULL,
  `corretor` varchar(100) NOT NULL,
  `quartos` int(11) DEFAULT 0,
  `banheiros` int(11) DEFAULT 0,
  `vagas` int(11) DEFAULT 0,
  `status` varchar(50) DEFAULT NULL,
  `negocio` varchar(20) DEFAULT 'Venda',
  `valor` varchar(50) DEFAULT NULL,
  `localizacao` varchar(100) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `imoveis`
--

INSERT INTO `imoveis` (`idimovel`, `idcategoria`, `titulo`, `foto`, `metragem`, `corretor`, `quartos`, `banheiros`, `vagas`, `status`, `negocio`, `valor`, `localizacao`, `descricao`, `id_usuario`) VALUES
(1, 1, 'casa com piscina', 'cas1.jpg', 80, 'gabi', 1, 2, 1, 'Em Breve', 'Aluguel', '920,00 ', 'Cajati', '', NULL),
(5, 3, 'Terreno', 'WhatsAppImage2026-04-20at19.22.27.jpeg', 200, '', 0, 0, 0, 'Vendido', 'Venda', '50.000,00', 'miracatu', '', NULL),
(6, 4, 'Salão', 'WhatsAppImage2026-04-21at12.28.23.jpeg', 80, '', 0, 1, 0, 'Disponível', 'Aluguel', '500.000,00', 'pedro de toledo', 'dsadasfdsaffafdfsfds', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `login` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `nivel` enum('admin','colaborador') DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nome`, `login`, `senha`, `nivel`) VALUES
(1, 'Gabriela Admin', 'admin', '123456', 'admin'),
(2, 'Branco', 'branco@gmail.com', '12345678', 'colaborador');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`idcategoria`);

--
-- Índices de tabela `configuracoes`
--
ALTER TABLE `configuracoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `fotos_imovel`
--
ALTER TABLE `fotos_imovel`
  ADD PRIMARY KEY (`idfoto`);

--
-- Índices de tabela `imoveis`
--
ALTER TABLE `imoveis`
  ADD PRIMARY KEY (`idimovel`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `idcategoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `fotos_imovel`
--
ALTER TABLE `fotos_imovel`
  MODIFY `idfoto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `imoveis`
--
ALTER TABLE `imoveis`
  MODIFY `idimovel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
