-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 07/12/2026 às 21:33
-- Versão do servidor: 10.11.19-MariaDB
-- Versão do PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ponto_virgula`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cafe`
--

CREATE TABLE `cafe` (
  `id_cafe` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `categoria` varchar(50) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `cafe`
--

INSERT INTO `cafe` (`id_cafe`, `nome`, `descricao`, `categoria`, `preco`, `imagem`, `ativo`) VALUES
(1, 'Cappuccino', 'Café espresso com leite cremoso e chocolate.', 'Cafés quentes', 12.00, '/PontoEVirgula-Site/assets/img/cafe/cappuccino.jpg', 1),
(2, 'Espresso', 'Café intenso e aromático, extraído na medida certa.', 'Cafés quentes', 7.00, '/PontoEVirgula-Site/assets/img/cafe/espresso.jpg', 1),
(3, 'Latte', 'Café espresso com leite vaporizado e espuma delicada.', 'Cafés quentes', 11.00, '/PontoEVirgula-Site/assets/img/cafe/latte.jpg', 1),
(4, 'Mocha', 'Uma combinação de café, leite e chocolate.', 'Cafés quentes', 13.00, '/PontoEVirgula-Site/assets/img/cafe/mocha.jpg', 1),
(5, 'Iced Coffee', 'Café refrescante servido com gelo.', 'Bebidas geladas', 10.00, '/PontoEVirgula-Site/assets/img/cafe/iced_coffee.jpg', 1),
(6, 'Iced Latte', 'Espresso com leite gelado e cubos de gelo.', 'Bebidas geladas', 13.00, '/PontoEVirgula-Site/assets/img/cafe/iced_latte.jpg', 1),
(7, 'Frappé', 'Bebida cremosa de café batida com gelo.', 'Bebidas geladas', 16.00, '/PontoEVirgula-Site/assets/img/cafe/frappe.jpg', 1),
(8, 'Chocolate Gelado', 'Chocolate cremoso servido gelado.', 'Bebidas geladas', 14.00, '/PontoEVirgula-Site/assets/img/cafe/chocolate_gelado.jpg', 1),
(9, 'Brownie', 'Brownie de chocolate com interior macio.', 'Doces', 9.00, '/PontoEVirgula-Site/assets/img/cafe/brownie.jpg', 1),
(10, 'Bolo de Chocolate', 'Fatia de bolo artesanal com cobertura de chocolate.', 'Doces', 14.00, '/PontoEVirgula-Site/assets/img/cafe/bolo_chocolate.jpg', 1),
(11, 'Torta de Limão', 'Massa delicada com recheio cremoso de limão.', 'Doces', 15.00, '/PontoEVirgula-Site/assets/img/cafe/torta_limao.jpg', 1),
(12, 'Cookie', 'Cookie artesanal com gotas de chocolate.', 'Doces', 7.00, '/PontoEVirgula-Site/assets/img/cafe/cookie.jpg', 1),
(13, 'Croissant', 'Massa folhada artesanal, leve e amanteigada.', 'Salgados', 12.00, '/PontoEVirgula-Site/assets/img/cafe/croissant.jpg', 1),
(14, 'Pão de Queijo', 'Pão de queijo dourado e macio por dentro.', 'Salgados', 5.00, '/PontoEVirgula-Site/assets/img/cafe/pao_queijo.jpg', 1),
(15, 'Quiche', 'Quiche artesanal com recheio cremoso de queijo.', 'Salgados', 14.00, '/PontoEVirgula-Site/assets/img/cafe/quiche.jpg', 1),
(16, 'Sanduíche Natural', 'Sanduíche de frango com vegetais frescos.', 'Salgados', 15.00, '/PontoEVirgula-Site/assets/img/cafe/sanduiche.jpg', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `itens_pedido`
--

CREATE TABLE `itens_pedido` (
  `id_item_pedido` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_livro` int(11) DEFAULT NULL,
  `id_variacao` int(11) DEFAULT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL
) ;

--
-- Despejando dados para a tabela `itens_pedido`
--

INSERT INTO `itens_pedido` (`id_item_pedido`, `id_pedido`, `id_livro`, `id_variacao`, `quantidade`, `preco_unitario`) VALUES
(1, 1, NULL, 20, 1, 9.00),
(2, 1, NULL, 23, 1, 7.00),
(3, 1, 4, NULL, 2, 59.90),
(4, 2, 11, NULL, 1, 52.90),
(5, 3, NULL, 22, 1, 15.00),
(6, 4, 6, NULL, 2, 39.90),
(7, 4, 13, NULL, 1, 46.90),
(8, 4, NULL, 5, 1, 11.00),
(9, 5, 6, NULL, 1, 39.90),
(10, 5, NULL, 20, 1, 9.00),
(11, 5, NULL, 10, 1, 16.00),
(12, 6, 14, NULL, 1, 64.90);

-- --------------------------------------------------------

--
-- Estrutura para tabela `livros`
--

CREATE TABLE `livros` (
  `id_livro` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `autor` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `capa` varchar(255) DEFAULT NULL,
  `categoria` varchar(60) DEFAULT NULL,
  `destaque` tinyint(1) DEFAULT 0,
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `livros`
--

INSERT INTO `livros` (`id_livro`, `titulo`, `autor`, `descricao`, `preco`, `capa`, `categoria`, `destaque`, `ativo`) VALUES
(1, 'A elegância do ouriço', 'Muriel Barbery', 'Uma história sobre encontros, sensibilidade e a beleza das pequenas coisas.', 59.90, '/PontoEVirgula-Site/assets/img/livros/ourico.jpg', 'Literatura', 1, 1),
(2, 'A biblioteca da meia-noite', 'Matt Haig', 'Uma narrativa sobre escolhas, possibilidades e os caminhos da vida.', 54.90, '/PontoEVirgula-Site/assets/img/livros/biblioteca.jpg', 'Ficção', 1, 1),
(3, 'Dias de abandono', 'Elena Ferrante', 'Uma narrativa intensa sobre identidade, relações e recomeços.', 49.90, '/PontoEVirgula-Site/assets/img/livros/abandono.jpg', 'Literatura', 0, 1),
(4, 'Torto Arado', 'Itamar Vieira Junior', 'Uma narrativa sobre memória, identidade e relações familiares no sertão baiano.', 59.90, '/PontoEVirgula-Site/assets/img/livros/torto-arado.jpg', 'Literatura', 1, 1),
(5, 'Quarto de Despejo', 'Carolina Maria de Jesus', 'Um diário marcante sobre a vida na favela e as desigualdades sociais.', 49.90, '/PontoEVirgula-Site/assets/img/livros/quarto-de-despejo.jpg', 'Literatura', 0, 1),
(6, 'A Hora da Estrela', 'Clarice Lispector', 'A história de Macabéa e suas experiências de invisibilidade e existência.', 39.90, '/PontoEVirgula-Site/assets/img/livros/a-hora-da-estrela.jpg', 'Literatura', 1, 1),
(7, 'Dom Casmurro', 'Machado de Assis', 'Um clássico da literatura brasileira sobre memória, ciúme e dúvidas.', 42.90, '/PontoEVirgula-Site/assets/img/livros/dom-casmurro.jpg', 'Literatura', 0, 1),
(8, 'O Avesso da Pele', 'Jeferson Tenório', 'Uma história sobre relações familiares, identidade e questões raciais.', 54.90, '/PontoEVirgula-Site/assets/img/livros/o-avesso-da-pele.jpg', 'Literatura', 0, 1),
(9, 'Orgulho e Preconceito', 'Jane Austen', 'Um romance clássico sobre amor, costumes e diferenças sociais.', 49.90, '/PontoEVirgula-Site/assets/img/livros/orgulho-e-preconceito.jpg', 'Romance', 0, 1),
(10, 'Persuasão', 'Jane Austen', 'Uma narrativa sobre escolhas, amadurecimento e segundas oportunidades.', 44.90, '/PontoEVirgula-Site/assets/img/livros/persuasao.jpg', 'Romance', 0, 1),
(11, 'A Vida Invisível de Eurídice Gusmão', 'Martha Batalha', 'Uma narrativa sobre expectativas sociais e a vida de duas irmãs.', 52.90, '/PontoEVirgula-Site/assets/img/livros/a-vida-invisivel-de-euridice-gusmao.jpg', 'Romance', 1, 1),
(12, 'O Conto da Aia', 'Margaret Atwood', 'Uma distopia sobre poder, controle e liberdade individual.', 59.90, '/PontoEVirgula-Site/assets/img/livros/o-conto-da-aia.jpg', 'Ficção', 0, 1),
(13, 'Fahrenheit 451', 'Ray Bradbury', 'Uma distopia sobre censura, conhecimento e liberdade de pensamento.', 46.90, '/PontoEVirgula-Site/assets/img/livros/fahrenheit-451.jpg', 'Ficção', 1, 1),
(14, 'Cem Anos de Solidão', 'Gabriel García Márquez', 'A história de várias gerações da família Buendía em Macondo.', 64.90, '/PontoEVirgula-Site/assets/img/livros/cem-anos-de-solidao.jpg', 'Ficção', 0, 1),
(15, 'O Pequeno Príncipe', 'Antoine de Saint-Exupéry', 'Uma narrativa poética sobre amizade, afeto e o olhar sobre o mundo.', 39.90, '/PontoEVirgula-Site/assets/img/livros/o-pequeno-principe.jpg', 'Literatura', 0, 1),
(16, 'Alguma Poesia', 'Carlos Drummond de Andrade', 'Uma coletânea de poemas sobre cotidiano, sentimentos e existência.', 42.90, '/PontoEVirgula-Site/assets/img/livros/alguma-poesia.jpg', 'Poesia', 0, 1),
(17, 'Sapiens', 'Yuval Noah Harari', 'Uma reflexão sobre a trajetória da humanidade e suas transformações.', 69.90, '/PontoEVirgula-Site/assets/img/livros/sapiens.jpg', 'Não ficção', 0, 1),
(18, 'A Coragem de Ser Imperfeito', 'Brené Brown', 'Uma reflexão sobre vulnerabilidade, autenticidade e aceitação.', 54.90, '/PontoEVirgula-Site/assets/img/livros/a-coragem-de-ser-imperfeito.jpg', 'Não ficção', 0, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `data_pedido` datetime NOT NULL DEFAULT current_timestamp(),
  `valor_total` decimal(10,2) NOT NULL,
  `status` enum('pendente','concluido','cancelado') NOT NULL DEFAULT 'pendente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `data_pedido`, `valor_total`, `status`) VALUES
(1, '2026-12-06 21:34:03', 135.80, 'pendente'),
(2, '2026-12-06 21:34:20', 52.90, 'pendente'),
(3, '2026-12-06 21:42:18', 15.00, 'pendente'),
(4, '2026-12-06 21:42:58', 137.70, 'pendente'),
(5, '2026-12-07 07:50:03', 64.90, 'pendente'),
(6, '2026-12-07 16:57:03', 64.90, 'pendente');

-- --------------------------------------------------------

--
-- Estrutura para tabela `variacao_cafe`
--

CREATE TABLE `variacao_cafe` (
  `id_variacao` int(11) NOT NULL,
  `id_cafe` int(11) NOT NULL,
  `tamanho` varchar(30) NOT NULL,
  `quantidade` decimal(10,2) NOT NULL,
  `unidade_medida` varchar(10) NOT NULL,
  `ajuste_preco` decimal(10,2) DEFAULT 0.00,
  `ativo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `variacao_cafe`
--

INSERT INTO `variacao_cafe` (`id_variacao`, `id_cafe`, `tamanho`, `quantidade`, `unidade_medida`, `ajuste_preco`, `ativo`) VALUES
(1, 1, 'Pequeno', 200.00, 'ml', 0.00, 1),
(2, 1, 'Médio', 300.00, 'ml', 3.00, 1),
(3, 1, 'Grande', 400.00, 'ml', 6.00, 1),
(4, 2, 'Simples', 50.00, 'ml', 0.00, 1),
(5, 2, 'Duplo', 100.00, 'ml', 4.00, 1),
(6, 3, 'Pequeno', 200.00, 'ml', 0.00, 1),
(7, 3, 'Médio', 300.00, 'ml', 3.00, 1),
(8, 3, 'Grande', 400.00, 'ml', 6.00, 1),
(9, 4, 'Pequeno', 200.00, 'ml', 0.00, 1),
(10, 4, 'Médio', 300.00, 'ml', 3.00, 1),
(11, 4, 'Grande', 400.00, 'ml', 6.00, 1),
(12, 5, 'Médio', 300.00, 'ml', 0.00, 1),
(13, 5, 'Grande', 500.00, 'ml', 5.00, 1),
(14, 6, 'Médio', 300.00, 'ml', 0.00, 1),
(15, 6, 'Grande', 500.00, 'ml', 5.00, 1),
(16, 7, 'Médio', 300.00, 'ml', 0.00, 1),
(17, 7, 'Grande', 500.00, 'ml', 6.00, 1),
(18, 8, 'Médio', 300.00, 'ml', 0.00, 1),
(19, 8, 'Grande', 500.00, 'ml', 5.00, 1),
(20, 9, 'Individual', 1.00, 'un', 0.00, 1),
(21, 10, 'Fatia', 1.00, 'fatia', 0.00, 1),
(22, 11, 'Fatia', 1.00, 'fatia', 0.00, 1),
(23, 12, 'Individual', 1.00, 'un', 0.00, 1),
(24, 12, 'Porção', 3.00, 'un', 11.00, 1),
(25, 13, 'Individual', 1.00, 'un', 0.00, 1),
(26, 14, 'Individual', 1.00, 'un', 0.00, 1),
(27, 14, 'Porção', 3.00, 'un', 8.00, 1),
(28, 14, 'Porção', 6.00, 'un', 19.00, 1),
(29, 15, 'Individual', 1.00, 'un', 0.00, 1),
(30, 16, 'Individual', 1.00, 'un', 0.00, 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cafe`
--
ALTER TABLE `cafe`
  ADD PRIMARY KEY (`id_cafe`);

--
-- Índices de tabela `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD PRIMARY KEY (`id_item_pedido`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_livro` (`id_livro`),
  ADD KEY `id_variacao` (`id_variacao`);

--
-- Índices de tabela `livros`
--
ALTER TABLE `livros`
  ADD PRIMARY KEY (`id_livro`);

--
-- Índices de tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`);

--
-- Índices de tabela `variacao_cafe`
--
ALTER TABLE `variacao_cafe`
  ADD PRIMARY KEY (`id_variacao`),
  ADD KEY `id_cafe` (`id_cafe`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cafe`
--
ALTER TABLE `cafe`
  MODIFY `id_cafe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `itens_pedido`
--
ALTER TABLE `itens_pedido`
  MODIFY `id_item_pedido` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `livros`
--
ALTER TABLE `livros`
  MODIFY `id_livro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `variacao_cafe`
--
ALTER TABLE `variacao_cafe`
  MODIFY `id_variacao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD CONSTRAINT `itens_pedido_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`),
  ADD CONSTRAINT `itens_pedido_ibfk_2` FOREIGN KEY (`id_livro`) REFERENCES `livros` (`id_livro`),
  ADD CONSTRAINT `itens_pedido_ibfk_3` FOREIGN KEY (`id_variacao`) REFERENCES `variacao_cafe` (`id_variacao`);

--
-- Restrições para tabelas `variacao_cafe`
--
ALTER TABLE `variacao_cafe`
  ADD CONSTRAINT `variacao_cafe_ibfk_1` FOREIGN KEY (`id_cafe`) REFERENCES `cafe` (`id_cafe`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
