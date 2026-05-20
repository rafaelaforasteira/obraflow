-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 20/05/2026 às 22:42
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `gestao_obras`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cliente`
--

CREATE TABLE `cliente` (
  `idcliente` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cpf_cnpj` varchar(20) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `endereco` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cliente`
--

INSERT INTO `cliente` (`idcliente`, `nome`, `cpf_cnpj`, `telefone`, `email`, `endereco`) VALUES
(2, 'Raffaela Forasteira', '120.090.006-50', '22997810531', 'raffaelaforasteira@gmail.com', 'Rua Otávio Anzolin, 267');

-- --------------------------------------------------------

--
-- Estrutura para tabela `compra_material`
--

CREATE TABLE `compra_material` (
  `idcompra_material` int(11) NOT NULL,
  `data_compra` date NOT NULL,
  `quantidade` int(11) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `status_recebimento` varchar(30) NOT NULL,
  `idmaterial` int(11) NOT NULL,
  `idfornecedor` int(11) NOT NULL,
  `idobra` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `compra_material`
--

INSERT INTO `compra_material` (`idcompra_material`, `data_compra`, `quantidade`, `valor_total`, `status_recebimento`, `idmaterial`, `idfornecedor`, `idobra`) VALUES
(1, '2026-05-20', 1, 600.00, 'Pendente', 1, 1, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `conta_pagar`
--

CREATE TABLE `conta_pagar` (
  `idconta_pagar` int(11) NOT NULL,
  `descricao` varchar(150) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `data_vencimento` date NOT NULL,
  `data_pagamento` date DEFAULT NULL,
  `status` varchar(30) NOT NULL,
  `idfornecedor` int(11) DEFAULT NULL,
  `idobra` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `conta_pagar`
--

INSERT INTO `conta_pagar` (`idconta_pagar`, `descricao`, `valor`, `data_vencimento`, `data_pagamento`, `status`, `idfornecedor`, `idobra`) VALUES
(1, 'fsdfsdf', 10000.00, '2026-05-28', '2026-05-22', 'Em aberto', 1, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `equipamento`
--

CREATE TABLE `equipamento` (
  `idequipamento` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` varchar(150) DEFAULT NULL,
  `disponibilidade` varchar(30) NOT NULL,
  `custo_hora` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `equipamento`
--

INSERT INTO `equipamento` (`idequipamento`, `nome`, `descricao`, `disponibilidade`, `custo_hora`) VALUES
(1, 'betoneira', '', 'Em uso', 10.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `equipamento_obra`
--

CREATE TABLE `equipamento_obra` (
  `idequipamento_obra` int(11) NOT NULL,
  `horas_utilizadas` decimal(10,2) NOT NULL,
  `data_inicio` date DEFAULT NULL,
  `data_fim` date DEFAULT NULL,
  `idobra` int(11) NOT NULL,
  `idequipamento` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `equipamento_obra`
--

INSERT INTO `equipamento_obra` (`idequipamento_obra`, `horas_utilizadas`, `data_inicio`, `data_fim`, `idobra`, `idequipamento`) VALUES
(1, 150.00, '2026-05-20', '2026-05-30', 1, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `equipe_obra`
--

CREATE TABLE `equipe_obra` (
  `idequipe_obra` int(11) NOT NULL,
  `funcao_na_obra` varchar(50) NOT NULL,
  `horas_trabalhadas` decimal(10,2) NOT NULL,
  `data_inicio` date DEFAULT NULL,
  `data_fim` date DEFAULT NULL,
  `idobra` int(11) NOT NULL,
  `idfuncionario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `equipe_obra`
--

INSERT INTO `equipe_obra` (`idequipe_obra`, `funcao_na_obra`, `horas_trabalhadas`, `data_inicio`, `data_fim`, `idobra`, `idfuncionario`) VALUES
(1, 'pedreiro', 20.00, '2026-05-22', '2026-05-28', 1, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `fatura`
--

CREATE TABLE `fatura` (
  `idfatura` int(11) NOT NULL,
  `descricao` varchar(150) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `data_emissao` date NOT NULL,
  `vencimento` date NOT NULL,
  `status` varchar(30) NOT NULL,
  `idobra` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `fatura`
--

INSERT INTO `fatura` (`idfatura`, `descricao`, `valor_total`, `data_emissao`, `vencimento`, `status`, `idobra`) VALUES
(1, 'dfsdf', 10000.00, '2026-05-20', '2026-05-21', 'Paga', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `fornecedor`
--

CREATE TABLE `fornecedor` (
  `idfornecedor` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cnpj` varchar(18) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `endereco` varchar(150) DEFAULT NULL,
  `tipo_fornecimento` varchar(80) DEFAULT NULL,
  `avaliacao` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `fornecedor`
--

INSERT INTO `fornecedor` (`idfornecedor`, `nome`, `cnpj`, `telefone`, `email`, `endereco`, `tipo_fornecimento`, `avaliacao`) VALUES
(1, 'fornecedorteste', '125468788', '22997810531', 'teste@gmail.com', 'Rua Otávio Anzolin, 267', 'cimento', 'Bom');

-- --------------------------------------------------------

--
-- Estrutura para tabela `funcionario`
--

CREATE TABLE `funcionario` (
  `idfuncionario` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `cargo` varchar(50) NOT NULL,
  `salario` decimal(10,2) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `custo_hora` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `funcionario`
--

INSERT INTO `funcionario` (`idfuncionario`, `nome`, `cpf`, `cargo`, `salario`, `telefone`, `custo_hora`) VALUES
(1, 'marco', '063.422.016-09', 'pedreiro', 3000.00, '(22) 99781-0531', 2.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `manutencao_equipamento`
--

CREATE TABLE `manutencao_equipamento` (
  `idmanutencao` int(11) NOT NULL,
  `descricao` varchar(150) NOT NULL,
  `data_manutencao` date NOT NULL,
  `custo` decimal(10,2) DEFAULT NULL,
  `status` varchar(30) NOT NULL,
  `idequipamento` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `material`
--

CREATE TABLE `material` (
  `idmaterial` int(11) NOT NULL,
  `nome_material` varchar(100) NOT NULL,
  `unidade` varchar(20) NOT NULL,
  `quantidade_estoque` int(11) NOT NULL,
  `valor_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `material`
--

INSERT INTO `material` (`idmaterial`, `nome_material`, `unidade`, `quantidade_estoque`, `valor_unitario`) VALUES
(1, 'Cimento', 'saco', 30, 30.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `material_obra`
--

CREATE TABLE `material_obra` (
  `idmaterial_obra` int(11) NOT NULL,
  `quantidade_utilizada` int(11) NOT NULL,
  `fase_obra` varchar(50) NOT NULL,
  `data_utilizacao` date DEFAULT NULL,
  `idobra` int(11) NOT NULL,
  `idmaterial` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `material_obra`
--

INSERT INTO `material_obra` (`idmaterial_obra`, `quantidade_utilizada`, `fase_obra`, `data_utilizacao`, `idobra`, `idmaterial`) VALUES
(1, 20, 'Fundação', '2026-05-20', 1, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `movimentacao_estoque`
--

CREATE TABLE `movimentacao_estoque` (
  `idmovimentacao` int(11) NOT NULL,
  `tipo_movimentacao` varchar(30) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `data_movimentacao` date NOT NULL,
  `observacao` varchar(150) DEFAULT NULL,
  `idmaterial` int(11) NOT NULL,
  `idobra` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `movimentacao_estoque`
--

INSERT INTO `movimentacao_estoque` (`idmovimentacao`, `tipo_movimentacao`, `quantidade`, `data_movimentacao`, `observacao`, `idmaterial`, `idobra`) VALUES
(1, 'Saída', 20, '2026-05-20', 'Saída de material registrada para obra.', 1, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `obra`
--

CREATE TABLE `obra` (
  `idobra` int(11) NOT NULL,
  `nome_obra` varchar(100) NOT NULL,
  `tipo_obra` varchar(50) NOT NULL,
  `endereco` varchar(150) NOT NULL,
  `prazo_execucao` date NOT NULL,
  `estagio_atual` varchar(50) NOT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date DEFAULT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `idcliente` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `obra`
--

INSERT INTO `obra` (`idobra`, `nome_obra`, `tipo_obra`, `endereco`, `prazo_execucao`, `estagio_atual`, `data_inicio`, `data_fim`, `valor_total`, `idcliente`) VALUES
(1, 'Lage de casa', 'Bater uma lajezinha', 'Rua Otávio Anzolin', '2026-05-21', 'Planejada', '2026-05-21', '2026-05-29', 10000.00, 2);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pagamento`
--

CREATE TABLE `pagamento` (
  `idpagamento` int(11) NOT NULL,
  `data_pagamento` date NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `forma_pagamento` varchar(30) NOT NULL,
  `status` varchar(30) NOT NULL,
  `idfatura` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pagamento`
--

INSERT INTO `pagamento` (`idpagamento`, `data_pagamento`, `valor`, `forma_pagamento`, `status`, `idfatura`) VALUES
(1, '2026-05-22', 10000.00, 'Dinheiro', 'Confirmado', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `servico_obra`
--

CREATE TABLE `servico_obra` (
  `idservico_obra` int(11) NOT NULL,
  `descricao` varchar(150) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `data_servico` date NOT NULL,
  `status` varchar(30) NOT NULL,
  `idobra` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `servico_obra`
--

INSERT INTO `servico_obra` (`idservico_obra`, `descricao`, `valor`, `data_servico`, `status`, `idobra`) VALUES
(1, 'dfsdf', 10000.00, '2026-05-21', 'Pendente', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `idusuario` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` varchar(30) NOT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`idusuario`, `nome`, `email`, `senha`, `perfil`, `status`) VALUES
(1, 'Administrador', 'admin@obraflow.com', '123456', 'Administrador', 'Ativo'),
(2, 'Raffaela', 'raffaelaforasteira@gmail.com', '123456', 'Administrador', 'Ativo');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`idcliente`),
  ADD UNIQUE KEY `cpf_cnpj_UNIQUE` (`cpf_cnpj`);

--
-- Índices de tabela `compra_material`
--
ALTER TABLE `compra_material`
  ADD PRIMARY KEY (`idcompra_material`),
  ADD KEY `fk_compra_material_material_idx` (`idmaterial`),
  ADD KEY `fk_compra_material_fornecedor_idx` (`idfornecedor`),
  ADD KEY `fk_compra_material_obra_idx` (`idobra`);

--
-- Índices de tabela `conta_pagar`
--
ALTER TABLE `conta_pagar`
  ADD PRIMARY KEY (`idconta_pagar`),
  ADD KEY `fk_conta_pagar_fornecedor_idx` (`idfornecedor`),
  ADD KEY `fk_conta_pagar_obra_idx` (`idobra`);

--
-- Índices de tabela `equipamento`
--
ALTER TABLE `equipamento`
  ADD PRIMARY KEY (`idequipamento`);

--
-- Índices de tabela `equipamento_obra`
--
ALTER TABLE `equipamento_obra`
  ADD PRIMARY KEY (`idequipamento_obra`),
  ADD KEY `fk_equipamento_obra_obra_idx` (`idobra`),
  ADD KEY `fk_equipamento_obra_equipamento_idx` (`idequipamento`);

--
-- Índices de tabela `equipe_obra`
--
ALTER TABLE `equipe_obra`
  ADD PRIMARY KEY (`idequipe_obra`),
  ADD KEY `fk_equipe_obra_obra_idx` (`idobra`),
  ADD KEY `fk_equipe_obra_funcionario_idx` (`idfuncionario`);

--
-- Índices de tabela `fatura`
--
ALTER TABLE `fatura`
  ADD PRIMARY KEY (`idfatura`),
  ADD KEY `fk_fatura_obra_idx` (`idobra`);

--
-- Índices de tabela `fornecedor`
--
ALTER TABLE `fornecedor`
  ADD PRIMARY KEY (`idfornecedor`),
  ADD UNIQUE KEY `cnpj_UNIQUE` (`cnpj`);

--
-- Índices de tabela `funcionario`
--
ALTER TABLE `funcionario`
  ADD PRIMARY KEY (`idfuncionario`),
  ADD UNIQUE KEY `cpf_UNIQUE` (`cpf`);

--
-- Índices de tabela `manutencao_equipamento`
--
ALTER TABLE `manutencao_equipamento`
  ADD PRIMARY KEY (`idmanutencao`),
  ADD KEY `fk_manutencao_equipamento_idx` (`idequipamento`);

--
-- Índices de tabela `material`
--
ALTER TABLE `material`
  ADD PRIMARY KEY (`idmaterial`);

--
-- Índices de tabela `material_obra`
--
ALTER TABLE `material_obra`
  ADD PRIMARY KEY (`idmaterial_obra`),
  ADD KEY `fk_material_obra_obra_idx` (`idobra`),
  ADD KEY `fk_material_obra_material_idx` (`idmaterial`);

--
-- Índices de tabela `movimentacao_estoque`
--
ALTER TABLE `movimentacao_estoque`
  ADD PRIMARY KEY (`idmovimentacao`),
  ADD KEY `fk_movimentacao_estoque_material_idx` (`idmaterial`),
  ADD KEY `fk_movimentacao_estoque_obra_idx` (`idobra`);

--
-- Índices de tabela `obra`
--
ALTER TABLE `obra`
  ADD PRIMARY KEY (`idobra`),
  ADD KEY `fk_obra_cliente_idx` (`idcliente`);

--
-- Índices de tabela `pagamento`
--
ALTER TABLE `pagamento`
  ADD PRIMARY KEY (`idpagamento`),
  ADD KEY `fk_pagamento_fatura_idx` (`idfatura`);

--
-- Índices de tabela `servico_obra`
--
ALTER TABLE `servico_obra`
  ADD PRIMARY KEY (`idservico_obra`),
  ADD KEY `fk_servico_obra_obra_idx` (`idobra`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`idusuario`),
  ADD UNIQUE KEY `email_UNIQUE` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cliente`
--
ALTER TABLE `cliente`
  MODIFY `idcliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `compra_material`
--
ALTER TABLE `compra_material`
  MODIFY `idcompra_material` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `conta_pagar`
--
ALTER TABLE `conta_pagar`
  MODIFY `idconta_pagar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `equipamento`
--
ALTER TABLE `equipamento`
  MODIFY `idequipamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `equipamento_obra`
--
ALTER TABLE `equipamento_obra`
  MODIFY `idequipamento_obra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `equipe_obra`
--
ALTER TABLE `equipe_obra`
  MODIFY `idequipe_obra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `fatura`
--
ALTER TABLE `fatura`
  MODIFY `idfatura` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `fornecedor`
--
ALTER TABLE `fornecedor`
  MODIFY `idfornecedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `funcionario`
--
ALTER TABLE `funcionario`
  MODIFY `idfuncionario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `manutencao_equipamento`
--
ALTER TABLE `manutencao_equipamento`
  MODIFY `idmanutencao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `material`
--
ALTER TABLE `material`
  MODIFY `idmaterial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `material_obra`
--
ALTER TABLE `material_obra`
  MODIFY `idmaterial_obra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `movimentacao_estoque`
--
ALTER TABLE `movimentacao_estoque`
  MODIFY `idmovimentacao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `obra`
--
ALTER TABLE `obra`
  MODIFY `idobra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `pagamento`
--
ALTER TABLE `pagamento`
  MODIFY `idpagamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `servico_obra`
--
ALTER TABLE `servico_obra`
  MODIFY `idservico_obra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `idusuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `compra_material`
--
ALTER TABLE `compra_material`
  ADD CONSTRAINT `fk_compra_material_fornecedor` FOREIGN KEY (`idfornecedor`) REFERENCES `fornecedor` (`idfornecedor`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_compra_material_material` FOREIGN KEY (`idmaterial`) REFERENCES `material` (`idmaterial`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_compra_material_obra` FOREIGN KEY (`idobra`) REFERENCES `obra` (`idobra`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `conta_pagar`
--
ALTER TABLE `conta_pagar`
  ADD CONSTRAINT `fk_conta_pagar_fornecedor` FOREIGN KEY (`idfornecedor`) REFERENCES `fornecedor` (`idfornecedor`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_conta_pagar_obra` FOREIGN KEY (`idobra`) REFERENCES `obra` (`idobra`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `equipamento_obra`
--
ALTER TABLE `equipamento_obra`
  ADD CONSTRAINT `fk_equipamento_obra_equipamento` FOREIGN KEY (`idequipamento`) REFERENCES `equipamento` (`idequipamento`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_equipamento_obra_obra` FOREIGN KEY (`idobra`) REFERENCES `obra` (`idobra`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `equipe_obra`
--
ALTER TABLE `equipe_obra`
  ADD CONSTRAINT `fk_equipe_obra_funcionario` FOREIGN KEY (`idfuncionario`) REFERENCES `funcionario` (`idfuncionario`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_equipe_obra_obra` FOREIGN KEY (`idobra`) REFERENCES `obra` (`idobra`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `fatura`
--
ALTER TABLE `fatura`
  ADD CONSTRAINT `fk_fatura_obra` FOREIGN KEY (`idobra`) REFERENCES `obra` (`idobra`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `manutencao_equipamento`
--
ALTER TABLE `manutencao_equipamento`
  ADD CONSTRAINT `fk_manutencao_equipamento` FOREIGN KEY (`idequipamento`) REFERENCES `equipamento` (`idequipamento`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `material_obra`
--
ALTER TABLE `material_obra`
  ADD CONSTRAINT `fk_material_obra_material` FOREIGN KEY (`idmaterial`) REFERENCES `material` (`idmaterial`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_material_obra_obra` FOREIGN KEY (`idobra`) REFERENCES `obra` (`idobra`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `movimentacao_estoque`
--
ALTER TABLE `movimentacao_estoque`
  ADD CONSTRAINT `fk_movimentacao_estoque_material` FOREIGN KEY (`idmaterial`) REFERENCES `material` (`idmaterial`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_movimentacao_estoque_obra` FOREIGN KEY (`idobra`) REFERENCES `obra` (`idobra`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Restrições para tabelas `obra`
--
ALTER TABLE `obra`
  ADD CONSTRAINT `fk_obra_cliente` FOREIGN KEY (`idcliente`) REFERENCES `cliente` (`idcliente`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `pagamento`
--
ALTER TABLE `pagamento`
  ADD CONSTRAINT `fk_pagamento_fatura` FOREIGN KEY (`idfatura`) REFERENCES `fatura` (`idfatura`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `servico_obra`
--
ALTER TABLE `servico_obra`
  ADD CONSTRAINT `fk_servico_obra_obra` FOREIGN KEY (`idobra`) REFERENCES `obra` (`idobra`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
