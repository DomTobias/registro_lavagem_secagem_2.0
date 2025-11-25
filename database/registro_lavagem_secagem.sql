CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nome_cliente` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `historico_lavagem` (
  `id_historico` int(11) NOT NULL,
  `data_inicio` datetime DEFAULT current_timestamp(),
  `hora_inicio` time DEFAULT curtime(),
  `hora_final` time DEFAULT curtime(),
  `maquina` int(11) NOT NULL,
  `id_processo` int(11) NOT NULL,
  `peso` double(10,2) NOT NULL,
  `id_operador` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `historico_rotas` (
  `id_historico` int(11) NOT NULL,
  `tipo` enum('definida','extra') NOT NULL,
  `id_rota_origem` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `material` varchar(100) NOT NULL,
  `data_inicio` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `data_fechamento` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `lavagem` (
  `id_lavagem` int(11) NOT NULL,
  `data_inicio` datetime DEFAULT current_timestamp(),
  `hora_inicio` time DEFAULT curtime(),
  `maquina` int(11) NOT NULL,
  `id_processo` int(11) NOT NULL,
  `peso` double(10,2) NOT NULL,
  `id_operador` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `material` (
  `id_material` int(11) NOT NULL,
  `nome_material` varchar(100) NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `tamanho` varchar(50) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `data_cadastro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `nome_rota` (
  `id_nome_rota` int(11) NOT NULL,
  `nome_rota` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `operadores` (
  `id_operador` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `data_criacao` date DEFAULT curdate(),
  `hora_criacao` time DEFAULT curtime()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pesagem` (
  `id_pesagem` int(11) NOT NULL,
  `data_inicio` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `hora_inicio` time NOT NULL DEFAULT curtime(),
  `id_cliente` int(11) NOT NULL,
  `peso` double(10,2) NOT NULL,
  `tara` double(10,2) DEFAULT NULL,
  `peso_bruto` double(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `rotas_definidas` (
  `id_rota_definida` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `dia_entrega` varchar(50) DEFAULT NULL,
  `id_nome_rota` int(11) DEFAULT NULL,
  `horario_entrega_de` time DEFAULT NULL,
  `horario_entrega_ate` time DEFAULT NULL,
  `entrega_dia` tinyint(4) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'agendada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `rotas_extras` (
  `id_rota_extra` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `id_material` int(11) DEFAULT NULL,
  `hora_rota` time DEFAULT NULL,
  `status` enum('agendada','andamento','concluída') DEFAULT 'agendada',
  `quantidade` int(11) DEFAULT NULL,
  `data_rota` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `rotas_extras_materiais` (
  `id` int(11) NOT NULL,
  `id_rota_extra` int(11) NOT NULL,
  `id_material` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `secagem` (
  `id_secagem` int(11) NOT NULL,
  `data_inicio` datetime DEFAULT current_timestamp(),
  `hora_inicio` time DEFAULT curtime(),
  `secadora` int(11) NOT NULL,
  `id_processo` int(11) NOT NULL,
  `id_operador` int(11) NOT NULL,
  `peso` double(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
