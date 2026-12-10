-- ============================================================================
-- HOMESPORTS&BAR — BANCO DE DADOS COMPLETO (MySQL / MariaDB - XAMPP)
-- Arquitetura preparada com arena_id para futura expansão SaaS multi-quadras
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `homesportsbar_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `homesportsbar_db`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Limpeza segura caso reimporte o script em ambiente de desenvolvimento
DROP TABLE IF EXISTS `booking_items`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `fixed_blocks`;
DROP TABLE IF EXISTS `operating_hours`;
DROP TABLE IF EXISTS `custom_items`;
DROP TABLE IF EXISTS `packages`;
DROP TABLE IF EXISTS `gallery_media`;
DROP TABLE IF EXISTS `testimonials`;
DROP TABLE IF EXISTS `admins`;
DROP TABLE IF EXISTS `arenas`;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- 1. TABELA: arenas (Configurações gerais do espaço e regras de negócio)
-- ============================================================================
CREATE TABLE `arenas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(80) NOT NULL,
  `city` VARCHAR(80) NOT NULL DEFAULT 'Canoas - RS',
  `address` VARCHAR(255) DEFAULT 'Av. Inconfidência, 740 - Centro, Canoas - RS',
  `whatsapp` VARCHAR(25) NOT NULL DEFAULT '5551983310317',
  `instagram_handle` VARCHAR(80) DEFAULT '@homesportsebar',
  `webarena_url` VARCHAR(255) DEFAULT NULL,
  `capacity_kiosk` SMALLINT UNSIGNED NOT NULL DEFAULT 40,
  `capacity_total` SMALLINT UNSIGNED NOT NULL DEFAULT 120,
  `capacity_party_inflatable` SMALLINT UNSIGNED NOT NULL DEFAULT 60,
  `capacity_party_no_inflatable` SMALLINT UNSIGNED NOT NULL DEFAULT 80,
  `kiosk_block_hours` TINYINT UNSIGNED NOT NULL DEFAULT 4,
  `min_court_hours` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `min_party_custom_hours` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `extra_hour_price` DECIMAL(10,2) NOT NULL DEFAULT 450.00,
  `extra_guest_food_price` DECIMAL(10,2) NOT NULL DEFAULT 65.00,
  `party_deposit_percent` DECIMAL(5,2) NOT NULL DEFAULT 30.00,
  `party_buffer_minutes` SMALLINT UNSIGNED NOT NULL DEFAULT 60,
  `game_cancel_days` TINYINT UNSIGNED NOT NULL DEFAULT 4,
  `rules_json` LONGTEXT DEFAULT NULL,
  `cancellation_policy_json` LONGTEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_arenas_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. TABELA: admins (Acesso exclusivo do proprietário ao painel /admin)
-- ============================================================================
CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `arena_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admins_email` (`email`),
  CONSTRAINT `fk_admins_arena` FOREIGN KEY (`arena_id`) REFERENCES `arenas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. TABELA: packages (Pacotes fixos de FutFestas - Ouro, Prata, Bronze, Light, Mini)
-- ============================================================================
CREATE TABLE `packages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `arena_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(60) NOT NULL,
  `badge_label` VARCHAR(60) DEFAULT NULL,
  `accent_color` VARCHAR(30) DEFAULT 'emerald',
  `duration_hours` TINYINT UNSIGNED NOT NULL DEFAULT 4,
  `price_friday` DECIMAL(10,2) NOT NULL,
  `price_saturday` DECIMAL(10,2) NOT NULL,
  `price_sunday` DECIMAL(10,2) NOT NULL,
  `included_food_guests` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `has_inflatables` TINYINT(1) NOT NULL DEFAULT 0,
  `food_note` VARCHAR(160) DEFAULT NULL,
  `short_description` VARCHAR(255) DEFAULT NULL,
  `items_json` LONGTEXT NOT NULL,
  `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_packages_arena_slug` (`arena_id`, `slug`),
  CONSTRAINT `fk_packages_arena` FOREIGN KEY (`arena_id`) REFERENCES `arenas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. TABELA: custom_items (Itens do Configurador Drag & Drop "Personalize seu Pacote")
-- ============================================================================
CREATE TABLE `custom_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `arena_id` INT UNSIGNED NOT NULL,
  `code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `category` ENUM('espaco','equipe','lazer','decoracao','alimentacao','conveniencia') NOT NULL DEFAULT 'lazer',
  `icon` VARCHAR(50) DEFAULT 'sparkles',
  `unit_type` ENUM('hour','fixed','person','unit','vehicle') NOT NULL DEFAULT 'fixed',
  `unit_label` VARCHAR(40) NOT NULL DEFAULT 'unid.',
  `price` DECIMAL(10,2) NOT NULL,
  `min_qty` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `max_qty` SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  `is_mandatory` TINYINT(1) NOT NULL DEFAULT 0,
  `exclusive_group` VARCHAR(40) DEFAULT NULL,
  `triggers_inflatable_limit` TINYINT(1) NOT NULL DEFAULT 0,
  `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_custom_items_arena_code` (`arena_id`, `code`),
  CONSTRAINT `fk_custom_items_arena` FOREIGN KEY (`arena_id`) REFERENCES `arenas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. TABELA: operating_hours (Expediente padrão por dia da semana: 0=Dom .. 6=Sáb)
-- ============================================================================
CREATE TABLE `operating_hours` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `arena_id` INT UNSIGNED NOT NULL,
  `day_of_week` TINYINT UNSIGNED NOT NULL COMMENT '0=Dom, 1=Seg, 2=Ter, 3=Qua, 4=Qui, 5=Sex, 6=Sáb',
  `day_name` VARCHAR(25) NOT NULL,
  `open_time` TIME NOT NULL,
  `close_time` TIME NOT NULL,
  `closes_next_day` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 quando fecha após meia-noite (ex: 00:30)',
  `has_daytime_slots` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 para Ter/Qui com possíveis horários diurnos',
  `notes` VARCHAR(255) DEFAULT NULL,
  `is_open` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_operating_arena_day` (`arena_id`, `day_of_week`),
  CONSTRAINT `fk_operating_arena` FOREIGN KEY (`arena_id`) REFERENCES `arenas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. TABELA: fixed_blocks (Bloqueios semanais fixos: Escolinhas, Karuna, Mensalistas)
-- ============================================================================
CREATE TABLE `fixed_blocks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `arena_id` INT UNSIGNED NOT NULL,
  `day_of_week` TINYINT UNSIGNED NOT NULL COMMENT '0=Dom, 1=Seg, 2=Ter, 3=Qua, 4=Qui, 5=Sex, 6=Sáb',
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `block_type` ENUM('escolinha','mensalista','manutencao','outro') NOT NULL,
  `space_target` ENUM('quadra','quiosque','espaco_completo') NOT NULL DEFAULT 'quadra',
  `title` VARCHAR(120) NOT NULL,
  `notes` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_fixed_blocks_day` (`arena_id`, `day_of_week`, `is_active`),
  CONSTRAINT `fk_fixed_blocks_arena` FOREIGN KEY (`arena_id`) REFERENCES `arenas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. TABELA: bookings (Orçamentos de FutFestas e Reservas de Quadra / Quiosque)
-- ============================================================================
CREATE TABLE `bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `arena_id` INT UNSIGNED NOT NULL,
  `protocol` VARCHAR(30) NOT NULL,
  `booking_type` ENUM('futfesta_fixo','futfesta_personalizado','jogo_quadra','jogo_quadra_quiosque','quiosque_avulso') NOT NULL,
  `space_reserved` ENUM('quadra','quiosque','espaco_completo') NOT NULL,
  `package_id` INT UNSIGNED DEFAULT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `customer_phone` VARCHAR(30) NOT NULL,
  `customer_email` VARCHAR(150) DEFAULT NULL,
  `event_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `duration_hours` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `extra_hours` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `buffer_before_minutes` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `buffer_after_minutes` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `adults_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `children_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `total_guests` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `has_inflatables` TINYINT(1) NOT NULL DEFAULT 0,
  `needs_bbq` TINYINT(1) NOT NULL DEFAULT 0,
  `theme_notes` VARCHAR(255) DEFAULT NULL,
  `customer_notes` TEXT DEFAULT NULL,
  `items_snapshot_json` LONGTEXT DEFAULT NULL,
  `subtotal_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `extra_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `deposit_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` ENUM('pix','credito','debito','dinheiro','presencial') NOT NULL DEFAULT 'pix',
  `status` ENUM('pendente_revisao','aguardando_sinal','confirmado','concluido','cancelado') NOT NULL DEFAULT 'pendente_revisao',
  `admin_notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_bookings_protocol` (`protocol`),
  KEY `idx_bookings_date_status` (`arena_id`, `event_date`, `status`),
  CONSTRAINT `fk_bookings_arena` FOREIGN KEY (`arena_id`) REFERENCES `arenas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bookings_package` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. TABELA: booking_items (Itens detalhados dos pacotes personalizados)
-- ============================================================================
CREATE TABLE `booking_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_id` INT UNSIGNED NOT NULL,
  `custom_item_id` INT UNSIGNED DEFAULT NULL,
  `item_name` VARCHAR(120) NOT NULL,
  `unit_label` VARCHAR(40) DEFAULT NULL,
  `quantity` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_booking_items_booking` (`booking_id`),
  CONSTRAINT `fk_booking_items_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_booking_items_custom` FOREIGN KEY (`custom_item_id`) REFERENCES `custom_items` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 9. TABELA: gallery_media (Vitrine do espaço e fotos/Reels de FutFestas / Instagram)
-- ============================================================================
CREATE TABLE `gallery_media` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `arena_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(120) NOT NULL,
  `caption` VARCHAR(255) DEFAULT NULL,
  `category` ENUM('futfesta','quadra','bar_quiosque','instagram') NOT NULL DEFAULT 'futfesta',
  `media_type` ENUM('image','video') NOT NULL DEFAULT 'image',
  `media_url` VARCHAR(255) NOT NULL,
  `instagram_permalink` VARCHAR(255) DEFAULT NULL,
  `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_gallery_arena` FOREIGN KEY (`arena_id`) REFERENCES `arenas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 10. TABELA: testimonials (Avaliações e depoimentos de clientes)
-- ============================================================================
CREATE TABLE `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `arena_id` INT UNSIGNED NOT NULL,
  `author_name` VARCHAR(100) NOT NULL,
  `author_role` VARCHAR(100) DEFAULT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `comment` TEXT NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_testimonials_arena` FOREIGN KEY (`arena_id`) REFERENCES `arenas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================================
-- CARGA INICIAL (SEEDS) — HOMESPORTS&BAR (Canoas/RS)
-- ============================================================================

-- 1. Arena Principal
INSERT INTO `arenas` (
  `id`, `name`, `slug`, `city`, `address`, `whatsapp`, `instagram_handle`, `webarena_url`,
  `capacity_kiosk`, `capacity_total`, `capacity_party_inflatable`, `capacity_party_no_inflatable`,
  `kiosk_block_hours`, `min_court_hours`, `min_party_custom_hours`,
  `extra_hour_price`, `extra_guest_food_price`, `party_deposit_percent`, `party_buffer_minutes`, `game_cancel_days`,
  `rules_json`, `cancellation_policy_json`
) VALUES (
  1,
  'HomeSports&Bar',
  'homesportsbar',
  'Canoas - RS',
  'Av. Inconfidência, 740 - Centro, Canoas - RS',
  '5551983310317',
  '@homesportsebar',
  NULL,
  40, 120, 60, 80,
  4, 1, 1,
  450.00, 65.00, 30.00, 60, 4,
  '["Não é pet friendly","Proibido utilizar chuteira de campo (apenas society ou tênis)","Proibido entrar com alimentos ou bebidas dentro da quadra","Em jogos avulsos marcados, não é permitido levar comidas ou bebidas externas","Proibido caixa de som externa (o espaço já conta com sonorização)","Proibido narguilé e equipamentos similares (há áreas restritas para fumantes)","Proibido permanecer sem camisa na área do bar"]',
  '{"jogos":"Cancelamento gratuito com até 4 dias de antecedência. Após esse prazo, será cobrado o valor integral do horário.","mensalistas":"Pagamento mensal fixo, sem devolução de valores por ausência.","festas_30_dias":"Até 30 dias antes do evento: devolução de 100% do valor pago.","festas_15_dias":"Entre 29 e 15 dias antes do evento: devolução de 50% do valor pago.","festas_menos_15":"Menos de 15 dias antes do evento: sem devolução do sinal."}'
);

-- 2. Usuário Administrador Inicial (Login: admin@homesportebar.com | Senha inicial: admin123)
INSERT INTO `admins` (`arena_id`, `name`, `email`, `password_hash`, `is_active`) VALUES
(1, 'Administrador HomeSports&Bar', 'admin@homesportebar.com', '$2y$10$.B9JioI0yN/gy0CUzrf3EuZn.FVI.MeWHZcW.KLTNgd5KGkDDWgxu', 1);

-- 3. Pacotes Fixos de FutFesta (valores e itens fiéis à documentação)
INSERT INTO `packages` (
  `arena_id`, `name`, `slug`, `badge_label`, `accent_color`, `duration_hours`,
  `price_friday`, `price_saturday`, `price_sunday`,
  `included_food_guests`, `has_inflatables`, `food_note`, `short_description`, `items_json`,
  `display_order`, `is_featured`, `is_active`
) VALUES
(
  1, 'Pacote Ouro', 'ouro', 'Experiência Completa All-Inclusive', 'amber', 4,
  5750.00, 6150.00, 6350.00,
  40, 1,
  'Alimentação completa inclusa para 40 pessoas (+R$ 65,00 por convidado extra)',
  'A festa definitiva sem nenhuma preocupação: espaço exclusivo, brinquedos, recreação, garçons e buffet completo.',
  '["4 horas de espaço exclusivo (Quadra + Salão + Tendas + Quiosque)","Coletes, bola e convite eletrônico personalizado","Decoração temática completa","Monitor de futebol para jogos e brincadeiras","Mesa de sinuca liberada","Brinquedo inflável + Cama elástica + Fliperama + 1 Monitor","Acesso ao estacionamento incluso","Alimentação completa p/ 40 pessoas (salgados, doces, buffet de salsipão, refrigerante e água mineral)","2 garçons adicionais exclusivos","Mesa de guloseimas + 15 lembrancinhas para amigos"]',
  1, 1, 1
),
(
  1, 'Pacote Prata', 'prata', 'Mais Escolhido c/ Brinquedos', 'slate', 4,
  2750.00, 3150.00, 3250.00,
  0, 1,
  'Alimentação por conta do cliente',
  'Toda a estrutura de diversão com brinquedos infláveis, fliperama, monitor de futebol e decoração temática.',
  '["4 horas de espaço exclusivo (Quadra + Salão + Tendas + Quiosque)","Coletes, bola e convite eletrônico personalizado","Decoração temática completa","Monitor de futebol para jogos e brincadeiras","Mesa de sinuca liberada","Brinquedo inflável + Cama elástica + Fliperama + 1 Monitor","Acesso ao estacionamento incluso","Alimentação e bebidas por conta do cliente"]',
  2, 0, 1
),
(
  1, 'Pacote Bronze', 'bronze', 'Futebol + Decoração', 'orange', 4,
  1850.00, 2250.00, 2350.00,
  0, 0,
  'Alimentação por conta do cliente',
  'Ideal para aniversários focados em futebol e resenha, já com monitor em quadra, sinuca e decoração temática.',
  '["4 horas de espaço exclusivo (Quadra + Salão + Tendas + Quiosque)","Coletes, bola e convite eletrônico personalizado","Decoração temática completa","Monitor de futebol para jogos e brincadeiras","Mesa de sinuca liberada","Acesso ao estacionamento incluso","Alimentação e bebidas por conta do cliente"]',
  3, 0, 1
),
(
  1, 'Pacote Light', 'light', 'Estrutura 4 Horas', 'emerald', 4,
  1150.00, 1550.00, 1650.00,
  0, 0,
  'Alimentação por conta do cliente',
  'Liberdade total para organizar sua festa do seu jeito aproveitando 4 horas do nosso espaço integrado.',
  '["4 horas de espaço exclusivo (Quadra + Salão + Tendas + Quiosque)","Coletes, bola e convite eletrônico personalizado","Acesso ao estacionamento incluso","Alimentação e bebidas por conta do cliente"]',
  4, 0, 1
),
(
  1, 'Pacote Mini', 'mini', 'Festa Rápida 2 Horas', 'sky', 2,
  750.00, 850.00, 950.00,
  0, 0,
  'Alimentação por conta do cliente',
  'Formato compacto de 2 horas para comemorar aniversários com muito futebol e praticidade.',
  '["2 horas de espaço exclusivo (Quadra + Salão + Tendas + Quiosque)","Coletes, bola e convite eletrônico personalizado","Acesso ao estacionamento incluso","Alimentação e bebidas por conta do cliente"]',
  5, 0, 1
);

-- 4. Itens Avulsos do Configurador "Personalize o seu Pacote" (Drag & Drop)
INSERT INTO `custom_items` (
  `arena_id`, `code`, `name`, `description`, `category`, `icon`,
  `unit_type`, `unit_label`, `price`, `min_qty`, `max_qty`,
  `is_mandatory`, `exclusive_group`, `triggers_inflatable_limit`, `display_order`, `is_active`
) VALUES
(
  1, 'hora_festa', 'Hora de Festa (Espaço Completo)',
  'Inclui quadra, quiosque, mesa de sinuca, churrasqueira com utensílios, descartáveis (pratinhos, garfinhos), convite eletrônico, colete, bola e som/playlist.',
  'espaco', 'trophy', 'hour', 'hora(s)', 400.00, 1, 10, 1, NULL, 0, 1, 1
),
(
  1, 'monitor_futebol', 'Monitor de Futebol',
  'Profissional dedicado para organizar times, arbitragem e brincadeiras em quadra.',
  'equipe', 'whistle', 'hour', 'hora(s)', 100.00, 1, 10, 0, NULL, 0, 2, 1
),
(
  1, 'recreacionista', 'Recreacionista',
  'Atividades recreativas e gincanas para manter as crianças animadas durante o evento.',
  'equipe', 'smile', 'hour', 'hora(s)', 100.00, 1, 10, 0, NULL, 0, 3, 1
),
(
  1, 'combo_brinquedos', 'Combo Brinquedos (Inflável + Fliperama + Cama Elástica)',
  'Pacote completo de brinquedos pelo período mínimo de 4 horas (capacidade máx. do evento passa a 60 convidados).',
  'lazer', 'gamepad', 'fixed', 'pacote 4h', 700.00, 1, 1, 0, NULL, 1, 4, 1
),
(
  1, 'decoracao_tematica', 'Decoração Temática',
  'Mesa decorada com um dos 4 temas disponíveis: Inter, Grêmio, Champions League ou Brasil.',
  'decoracao', 'party', 'fixed', 'evento', 250.00, 1, 1, 0, NULL, 0, 5, 1
),
(
  1, 'garcom', 'Garçom (Mínimo 4h)',
  'Profissional para atendimento e reposição de comidas e bebidas aos convidados (período de 4h).',
  'equipe', 'utensils', 'unit', 'garçom(ns)', 200.00, 1, 6, 0, NULL, 0, 6, 1
),
(
  1, 'alimentacao_basica', 'Alimentação Tradicional (Salgados + Doces + Bebidas)',
  'Salgadinhos, docinhos, refrigerante e água mineral calculados por convidado.',
  'alimentacao', 'pizza', 'person', 'pessoa(s)', 45.00, 10, 80, 0, 'alimentacao', 0, 7, 1
),
(
  1, 'alimentacao_salsipao', 'Alimentação Completa + Buffet de Salsipão',
  'Salgadinhos, docinhos, refrigerante, água mineral e o tradicional buffet de salsipão por convidado.',
  'alimentacao', 'flame', 'person', 'pessoa(s)', 65.00, 10, 80, 0, 'alimentacao', 0, 8, 1
),
(
  1, 'estacionamento', 'Acesso ao Estacionamento',
  'Vagas reservadas para os veículos dos seus convidados com entrada controlada.',
  'conveniencia', 'car', 'vehicle', 'veículo(s)', 10.00, 1, 50, 0, NULL, 0, 9, 1
);

-- 5. Horários de Funcionamento (0=Dom a 6=Sáb)
INSERT INTO `operating_hours` (`arena_id`, `day_of_week`, `day_name`, `open_time`, `close_time`, `closes_next_day`, `has_daytime_slots`, `notes`, `is_open`) VALUES
(1, 0, 'Domingo',       '10:00:00', '19:30:00', 0, 1, 'Aberto para FutFestas e locações diurnas/noturnas até 19h30.', 1),
(1, 1, 'Segunda-feira', '19:00:00', '00:30:00', 1, 0, 'Durante o dia funciona escolinha (10h-12h e 14h-19h30). Jogos à noite.', 1),
(1, 2, 'Terça-feira',   '19:00:00', '00:30:00', 1, 1, 'Horários diurnos (10h-12h e tarde) podem ser liberados sob consulta.', 1),
(1, 3, 'Quarta-feira',  '19:00:00', '00:30:00', 1, 0, 'Durante o dia funciona escolinha (10h-12h e 14h-19h30). Jogos à noite.', 1),
(1, 4, 'Quinta-feira',  '18:30:00', '00:30:00', 1, 1, 'Horários diurnos (10h-12h e tarde) podem ser liberados sob consulta.', 1),
(1, 5, 'Sexta-feira',   '19:00:00', '00:30:00', 1, 0, 'Durante o dia funciona parceira Karuna (09h-12h e 13h-17h). Noite p/ jogos e FutFestas.', 1),
(1, 6, 'Sábado',        '10:00:00', '21:30:00', 0, 1, 'Escolinha das 13h30 às 16h. Demais horários livres p/ FutFestas e jogos.', 1);

-- 6. Bloqueios Fixos Semanais (Escolinhas, Karuna e Mensalistas da documentação)
INSERT INTO `fixed_blocks` (`arena_id`, `day_of_week`, `start_time`, `end_time`, `block_type`, `space_target`, `title`, `notes`) VALUES
-- Escolinhas Segunda (1)
(1, 1, '10:00:00', '12:00:00', 'escolinha', 'quadra', 'Escolinha de Futebol (Manhã)', 'Turma fixa segunda manhã'),
(1, 1, '14:00:00', '19:30:00', 'escolinha', 'quadra', 'Escolinha de Futebol (Tarde)', 'Turma fixa segunda tarde'),
-- Escolinhas Quarta (3)
(1, 3, '10:00:00', '12:00:00', 'escolinha', 'quadra', 'Escolinha de Futebol (Manhã)', 'Turma fixa quarta manhã'),
(1, 3, '14:00:00', '19:30:00', 'escolinha', 'quadra', 'Escolinha de Futebol (Tarde)', 'Turma fixa quarta tarde'),
-- Karuna Contraturno Sexta (5)
(1, 5, '09:00:00', '12:00:00', 'escolinha', 'espaco_completo', 'Escolinha Karuna (Contraturno Manhã)', 'Parceira fixa sexta manhã'),
(1, 5, '13:00:00', '17:00:00', 'escolinha', 'espaco_completo', 'Escolinha Karuna (Contraturno Tarde)', 'Parceira fixa sexta tarde'),
-- Escolinha Sábado (6)
(1, 6, '13:30:00', '16:00:00', 'escolinha', 'quadra', 'Escolinha de Futebol (Sábado)', 'Turma fixa sábado tarde'),
-- Mensalistas Segunda (1): 19h30, 20h30, 21h30, 22h30
(1, 1, '19:30:00', '20:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Seg 19h30', NULL),
(1, 1, '20:30:00', '21:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Seg 20h30', NULL),
(1, 1, '21:30:00', '22:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Seg 21h30', NULL),
(1, 1, '22:30:00', '23:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Seg 22h30', NULL),
-- Mensalistas Terça (2): 19h30, 20h30, 21h30
(1, 2, '19:30:00', '20:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Ter 19h30', NULL),
(1, 2, '20:30:00', '21:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Ter 20h30', NULL),
(1, 2, '21:30:00', '22:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Ter 21h30', NULL),
-- Mensalistas Quarta (3): 19h30, 20h30, 21h30
(1, 3, '19:30:00', '20:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Qua 19h30', NULL),
(1, 3, '20:30:00', '21:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Qua 20h30', NULL),
(1, 3, '21:30:00', '22:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Qua 21h30', NULL),
-- Mensalistas Quinta (4): 18h30, 19h30, 20h30, 21h30
(1, 4, '18:30:00', '19:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Qui 18h30', NULL),
(1, 4, '19:30:00', '20:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Qui 19h30', NULL),
(1, 4, '20:30:00', '21:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Qui 20h30', NULL),
(1, 4, '21:30:00', '22:30:00', 'mensalista', 'quadra', 'Mensalista Fixo — Qui 21h30', NULL);

-- 7. Depoimentos Iniciais de Exemplo (Editáveis pelo Painel Admin)
INSERT INTO `testimonials` (`arena_id`, `author_name`, `author_role`, `rating`, `comment`, `is_active`) VALUES
(1, 'Fernanda Oliveira', 'Mãe do Lucas (9 anos) — FutFesta Ouro', 5, 'Melhor escolha que fizemos em Canoas! O espaço ter apenas uma entrada e saída deu uma tranquilidade enorme para deixar as crianças brincando na quadra e nos brinquedos enquanto os adultos curtiam no quiosque.', 1),
(1, 'Rafael Mendes', 'Grupo Mensalista de Quinta-feira', 5, 'Grama sintética muito bem cuidada, quadra coberta que salva nos dias de chuva e o bar/churrasqueira integrado para a resenha pós-jogo é nota 10.', 1),
(1, 'Juliana & Marcos Costa', 'Aniversário de 12 anos — Pacote Personalizado', 5, 'Montamos tudo do nosso jeito com monitor de futebol e buffet de salsipão. Organização impecável, todo mundo elogiou!', 1);
