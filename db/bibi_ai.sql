-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 29/09/2025 às 13:48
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
-- Banco de dados: `bibi_ai`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `funcionarios`
--

CREATE TABLE `funcionarios` (
  `idfuncionarios` int(10) UNSIGNED NOT NULL,
  `idSetorFunc` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `codFunc` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `nameFunc` varchar(60) NOT NULL DEFAULT '',
  `dataCadastro` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ativo` varchar(45) NOT NULL DEFAULT 'A',
  `senha` varchar(6) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `funcionarios`
--

INSERT INTO `funcionarios` (`idfuncionarios`, `idSetorFunc`, `codFunc`, `nameFunc`, `dataCadastro`, `ativo`, `senha`) VALUES
(7, 1, 1415, 'Rafael de Souza Fagundes', '2025-09-09 00:04:52', 'A', '030322'),
(8, 1, 1253, 'Vithor Correa Duarte', '2025-09-29 11:24:27', 'A', '123456'),
(9, 1, 2, 'Cleverson Duarte', '2025-09-29 11:24:56', 'A', '111111'),
(10, 1, 1353, 'Pedro Augusto', '2025-09-29 11:24:27', 'A', '123456'),
(11, 1, 749, 'Renan Ribeiro', '2025-09-29 11:24:27', 'A', '123456'),
(12, 1, 982, 'Patrickão', '2025-09-29 11:24:27', 'A', '123456'),
(13, 1, 1325, 'Khristiam', '2025-09-29 11:24:27', 'A', '123456');

-- --------------------------------------------------------

--
-- Estrutura para tabela `respostas`
--

CREATE TABLE `respostas` (
  `idrespostas` int(10) UNSIGNED NOT NULL,
  `pergunta_chave` varchar(255) NOT NULL DEFAULT '',
  `resposta` text NOT NULL DEFAULT '',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `respostas`
--

INSERT INTO `respostas` (`idrespostas`, `pergunta_chave`, `resposta`, `criado_em`) VALUES
(1, 'configurar impressora', 'Para configurar uma impressora em rede: Painel de Controle > Dispositivos e Impressoras > Adicionar Impressora > Selecionar \"Impressora de Rede\". Caso não apareça, verifique o compartilhamento no servidor.', '2025-09-14 18:01:07'),
(2, 'instalar impressora', 'Baixe o driver atualizado no site do fabricante. Após instalar, reinicie o computador e teste a impressão de página padrão.', '2025-09-14 18:01:07'),
(3, 'configurar outlook', 'No Outlook: Arquivo > Configurações de Conta > Novo. Preencha com seu e-mail corporativo e senha. Use IMAP como protocolo padrão.', '2025-09-14 18:01:07'),
(4, 'problema com e-mail', 'Verifique se a internet está funcionando. Se sim, feche e reabra o Outlook. Caso o erro persista, abra um chamado no TI.', '2025-09-14 18:01:07'),
(5, 'esqueci minha senha de rede', 'Agora deu ruim irmão, pergunta o Renanzão que ele tem a senha', '2025-09-14 18:37:36'),
(6, 'sem acesso à rede', 'Verifique primeiro os cabos de rede ou conexão Wi-Fi. Se persistir, reinicie o computador e tente novamente.', '2025-09-14 18:01:07'),
(7, 'sistema nao abre', 'Reinicie o computador e tente novamente. Se o erro continuar, capture a mensagem de erro e envie ao suporte.', '2025-09-14 18:01:07'),
(8, 'erro no sistema', 'Anote o código do erro exibido e abra um chamado no sistema de suporte técnico para análise.', '2025-09-14 18:01:07'),
(9, 'computador lento', 'Feche programas não utilizados e reinicie o computador. Se persistir, solicite manutenção preventiva ao TI.', '2025-09-14 18:01:07'),
(10, 'sem acesso à impressora', 'Verifique se a impressora está ligada e conectada. Caso esteja, reinicie o spooler de impressão ou entre em contato com o TI.', '2025-09-14 18:01:07');

-- --------------------------------------------------------

--
-- Estrutura para tabela `setores`
--

CREATE TABLE `setores` (
  `idsetores` int(10) UNSIGNED NOT NULL,
  `setor` varchar(45) NOT NULL DEFAULT '',
  `dataCad` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ativo` varchar(45) NOT NULL DEFAULT 'A'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `setores`
--

INSERT INTO `setores` (`idsetores`, `setor`, `dataCad`, `ativo`) VALUES
(1, 'TI', '2025-09-06 17:32:48', 'A'),
(2, 'RH/Comunicação', '2025-09-06 17:32:48', 'A'),
(3, 'Financeiro', '2025-09-06 17:32:48', 'A'),
(4, 'Cobrança', '2025-09-06 17:32:48', 'A'),
(5, 'Jurídico', '2025-09-06 17:32:48', 'A'),
(6, 'Televendas', '2025-09-06 17:32:48', 'A'),
(7, 'Call Center', '2025-09-06 17:32:48', 'A'),
(8, 'Comercial', '2025-09-06 17:32:48', 'A');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  ADD PRIMARY KEY (`idfuncionarios`,`idSetorFunc`),
  ADD KEY `FK_idsetor` (`idSetorFunc`);

--
-- Índices de tabela `respostas`
--
ALTER TABLE `respostas`
  ADD PRIMARY KEY (`idrespostas`);

--
-- Índices de tabela `setores`
--
ALTER TABLE `setores`
  ADD PRIMARY KEY (`idsetores`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  MODIFY `idfuncionarios` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `respostas`
--
ALTER TABLE `respostas`
  MODIFY `idrespostas` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `setores`
--
ALTER TABLE `setores`
  MODIFY `idsetores` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `funcionarios`
--
ALTER TABLE `funcionarios`
  ADD CONSTRAINT `FK_idsetor` FOREIGN KEY (`idSetorFunc`) REFERENCES `setores` (`idsetores`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
