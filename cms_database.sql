-- =====================================================
-- V-EXPEDITION CMS - Base de datos completa
-- =====================================================
-- Host: vuxmysql13
-- DB:   v_expedition
-- User: vexpedition
-- Pass: Vexpedition2026@
-- =====================================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `posts_tags`;
DROP TABLE IF EXISTS `tags`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `categorias`;
DROP TABLE IF EXISTS `testimonios`;
DROP TABLE IF EXISTS `galeria`;
DROP TABLE IF EXISTS `mensajes_chat`;
DROP TABLE IF EXISTS `reservas`;
DROP TABLE IF EXISTS `leads`;
DROP TABLE IF EXISTS `tours`;
DROP TABLE IF EXISTS `config`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- Tabla: users (Administradores del CMS)
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','editor') DEFAULT 'editor',
  `activo` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`nombre`, `email`, `password`, `rol`) VALUES
('Administrador', 'admin@v-expedition.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- --------------------------------------------------------
-- Tabla: tours (Paquetes turísticos)
-- --------------------------------------------------------
CREATE TABLE `tours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `descripcion_corta` text,
  `descripcion_completa` text,
  `precio` decimal(10,2) DEFAULT 0,
  `precio_oferta` decimal(10,2) DEFAULT NULL,
  `moneda` varchar(10) DEFAULT 'USD',
  `duracion` varchar(50) DEFAULT NULL,
  `dias` int(11) DEFAULT 1,
  `incluye` text,
  `no_incluye` text,
  `itinerario` text,
  `que_llevar` text,
  `punto_salida` varchar(255) DEFAULT NULL,
  `imagen_principal` varchar(255) DEFAULT NULL,
  `imagenes_galeria` text,
  `video_url` varchar(255) DEFAULT NULL,
  `destino` varchar(100) DEFAULT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `dificultad` enum('facil','moderado','exigente') DEFAULT 'facil',
  `disponible` tinyint(1) DEFAULT 1,
  `destacado` tinyint(1) DEFAULT 0,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `orden` int(11) DEFAULT 0,
  `meta_titulo` varchar(200) DEFAULT NULL,
  `meta_descripcion` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `destino` (`destino`),
  KEY `categoria` (`categoria`),
  KEY `estado` (`estado`),
  KEY `destacado` (`destacado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: categorias (Categorías de blog)
-- --------------------------------------------------------
CREATE TABLE `categorias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `descripcion` text,
  `orden` int(11) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categorias` (`nombre`, `slug`, `descripcion`, `orden`) VALUES
('Aventura', 'aventura', 'Tours y actividades de aventura en Petén', 1),
('Cultura Maya', 'cultura-maya', 'Artículos sobre la cultura e historia maya', 2),
('Arqueología', 'arqueologia', 'Sitios arqueológicos de la región maya', 3),
('Naturaleza', 'naturaleza', 'Flora, fauna y paisajes naturales de Petén', 4),
('Consejos de Viaje', 'consejos-de-viaje', 'Tips y recomendaciones para viajeros', 5),
('Gastronomía', 'gastronomia', 'Comida típica y experiencias culinarias', 6);

-- --------------------------------------------------------
-- Tabla: posts (Artículos del blog)
-- --------------------------------------------------------
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `resumen` text,
  `contenido` longtext,
  `imagen_destacada` varchar(255) DEFAULT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `autor` varchar(100) DEFAULT 'V-Expedition',
  `destacado` tinyint(1) DEFAULT 0,
  `estado` enum('borrador','publicado','archivado') DEFAULT 'borrador',
  `meta_titulo` varchar(200) DEFAULT NULL,
  `meta_descripcion` text,
  `fecha_publicacion` datetime DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `categoria_id` (`categoria_id`),
  KEY `estado` (`estado`),
  KEY `fecha_publicacion` (`fecha_publicacion`),
  FOREIGN KEY (`categoria_id`) REFERENCES `categorias`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: tags (Etiquetas para blog)
-- --------------------------------------------------------
CREATE TABLE `tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tags` (`nombre`, `slug`) VALUES
('Tikal', 'tikal'),
('Yaxhá', 'yaxha'),
('El Mirador', 'el-mirador'),
('Semuc Champey', 'semuc-champey'),
('Lago Petén Itzá', 'lago-peten-itza'),
('Flores', 'flores'),
('Cultura Maya', 'cultura-maya'),
('Aventura', 'aventura'),
('Naturaleza', 'naturaleza'),
('Consejos', 'consejos');

-- --------------------------------------------------------
-- Tabla: posts_tags (Relación muchos a muchos)
-- --------------------------------------------------------
CREATE TABLE `posts_tags` (
  `post_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL,
  PRIMARY KEY (`post_id`,`tag_id`),
  KEY `tag_id` (`tag_id`),
  FOREIGN KEY (`post_id`) REFERENCES `posts`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tag_id`) REFERENCES `tags`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: testimonios (Testimonios de clientes)
-- --------------------------------------------------------
CREATE TABLE `testimonios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) NOT NULL,
  `pais` varchar(50) DEFAULT NULL,
  `tour_realizado` varchar(200) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `testimonio` text NOT NULL,
  `calificacion` tinyint(1) DEFAULT 5,
  `destacado` tinyint(1) DEFAULT 0,
  `estado` enum('pendiente','aprobado','rechazado') DEFAULT 'pendiente',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `destacado` (`destacado`),
  KEY `estado` (`estado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: galeria (Galería de imágenes)
-- --------------------------------------------------------
CREATE TABLE `galeria` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) DEFAULT NULL,
  `descripcion` text,
  `imagen` varchar(255) NOT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `tour_id` int(11) DEFAULT NULL,
  `destacado` tinyint(1) DEFAULT 0,
  `orden` int(11) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `categoria` (`categoria`),
  KEY `tour_id` (`tour_id`),
  KEY `destacado` (`destacado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: leads (Contactos / Leads comerciales)
-- --------------------------------------------------------
CREATE TABLE `leads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `pais` varchar(50) DEFAULT NULL,
  `tour_interes` varchar(200) DEFAULT NULL,
  `mensaje` text,
  `fuente` enum('web','whatsapp','facebook','instagram','referido','otro') DEFAULT 'web',
  `estado` enum('nuevo','contactado','procesando','convertido','perdido') DEFAULT 'nuevo',
  `notas` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `estado` (`estado`),
  KEY `fuente` (`fuente`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: reservas (Reservas de tours)
-- --------------------------------------------------------
CREATE TABLE `reservas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) DEFAULT NULL,
  `lead_id` int(11) DEFAULT NULL,
  `tour_id` int(11) NOT NULL,
  `nombre_cliente` varchar(150) NOT NULL,
  `email_cliente` varchar(150) DEFAULT NULL,
  `telefono_cliente` varchar(30) DEFAULT NULL,
  `num_personas` int(11) DEFAULT 1,
  `fecha_tour` date DEFAULT NULL,
  `hora_tour` time DEFAULT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL,
  `precio_total` decimal(10,2) DEFAULT NULL,
  `metodo_pago` varchar(50) DEFAULT NULL,
  `estado` enum('pendiente','confirmada','cancelada','completada') DEFAULT 'pendiente',
  `notas` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `lead_id` (`lead_id`),
  KEY `tour_id` (`tour_id`),
  KEY `estado` (`estado`),
  KEY `fecha_tour` (`fecha_tour`),
  FOREIGN KEY (`lead_id`) REFERENCES `leads`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`tour_id`) REFERENCES `tours`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: mensajes_chat (Chat en vivo)
-- --------------------------------------------------------
CREATE TABLE `mensajes_chat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `session_id` varchar(100) NOT NULL,
  `lead_id` int(11) DEFAULT NULL,
  `mensaje` text NOT NULL,
  `tipo` enum('cliente','admin') DEFAULT 'cliente',
  `leido` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`),
  KEY `lead_id` (`lead_id`),
  KEY `leido` (`leido`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabla: config (Configuración del sitio CMS)
-- --------------------------------------------------------
CREATE TABLE `config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clave` varchar(100) NOT NULL,
  `valor` text,
  `descripcion` varchar(255) DEFAULT NULL,
  `categoria` varchar(50) DEFAULT 'general',
  `tipo` varchar(20) DEFAULT 'texto',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clave` (`clave`),
  KEY `categoria` (`categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `config` (`clave`, `valor`, `descripcion`, `categoria`, `tipo`) VALUES
('empresa_nombre', 'V-Expedition', 'Nombre de la empresa', 'empresa', 'texto'),
('empresa_email', 'info@v-expedition.com', 'Email de contacto', 'empresa', 'email'),
('empresa_telefono', '+502 1234 5678', 'Teléfono de contacto', 'empresa', 'texto'),
('empresa_direccion', 'Flores, Petén, Guatemala', 'Dirección física', 'empresa', 'texto'),
('whatsapp_numero', '50212345678', 'Número de WhatsApp (sin +)', 'whatsapp', 'texto'),
('whatsapp_mensaje', '¡Hola! Me interesa obtener información sobre los tours de V-Expedition.', 'Mensaje automático de WhatsApp', 'whatsapp', 'texto'),
('whatsapp_activo', '1', 'Activar botón flotante de WhatsApp', 'whatsapp', 'si_no'),
('chat_activo', '1', 'Activar chat interno', 'chat', 'si_no'),
('chat_titulo', '¿En qué podemos ayudarte?', 'Título del chat', 'chat', 'texto'),
('facebook_url', 'https://facebook.com/vexpedition', 'URL de Facebook', 'redes', 'url'),
('instagram_url', 'https://instagram.com/vexpedition', 'URL de Instagram', 'redes', 'url'),
('google_analytics', '', 'Código de Google Analytics (GA4)', 'seo', 'texto'),
('meta_descripcion', 'V-Expedition - Tours personalizados en Petén, Guatemala. Experiencias 360° en Tikal, Semuc Champey y más.', 'Descripción meta del sitio', 'seo', 'texto'),
('meta_keywords', 'tours petén, tikal, guatemala, viajes, aventura, cultura maya', 'Palabras clave SEO', 'seo', 'texto'),
('moneda_default', 'USD', 'Moneda por defecto', 'general', 'texto'),
('iva_incluido', '1', 'Precios incluyen IVA', 'general', 'si_no'),
('logo_url', '', 'URL del logotipo del sitio', 'apariencia', 'imagen'),
('hero_titulo', 'Descubre la magia de Petén', 'Título del hero principal', 'apariencia', 'texto'),
('hero_subtitulo', 'Tours exclusivos con guías locales expertos', 'Subtítulo del hero', 'apariencia', 'texto'),
('sitio_activo', '1', 'Activar/desactivar el sitio web', 'general', 'si_no'),
('mensaje_mantenimiento', 'Estamos realizando mejoras. Vuelve pronto.', 'Mensaje de sitio en mantenimiento', 'general', 'texto');

-- --------------------------------------------------------
-- Datos iniciales: Tours destacados
-- --------------------------------------------------------
INSERT INTO `tours` (`titulo`, `slug`, `descripcion_corta`, `descripcion_completa`, `precio`, `duracion`, `dias`, `incluye`, `no_incluye`, `destino`, `categoria`, `destacado`, `estado`, `orden`) VALUES
('Tikal Clásico - Experiencia Maya', 'tikal-clasico', 'Visita al sitio arqueológico más impresionante de la civilización maya en el corazón de la selva de Petén.', 'Embárcate en un viaje único al pasado maya visitando Tikal, uno de los sitios arqueológicos más fascinantes de Guatemala. Este tour te llevará a explorar las majestuosas pirámides, templos y plazas que fueron centro de una de las civilizaciones más importantes de Mesoamérica. Acompañado de guías locales expertos, descubrirás la historia, la arquitectura y los secretos de esta ciudad perdida en la selva.', 89.00, 'Día completo', 1, 'Transporte terrestre desde Flores / Entrada al parque Tikal / Guía certificado español/inglés / Almuerzo tipo buffet / Agua purificada / Seguro de viaje', 'Propinas / Gastos personales / Bebidas alcohólicas / Compras adicionales', 'Tikal', 'arqueologico', 1, 'activo', 1),
('Tikal Amanecer', 'tikal-amanecer', 'Vive la experiencia única de ver el amanecer desde la cima del Templo IV, con la selva despertando a tu alrededor.', 'Prepárate para una experiencia que permanecerá grabada en tu memoria para siempre. El tour de amanecer en Tikal te permite acceder al parque antes del amanecer, cuando la selva aún está envuelta en niebla. Subir al Templo IV y ver los primeros rayos del sol iluminar las copas de los árboles y las pirámides es un espectáculo que no tiene comparación.', 125.00, '5 horas (amanecer)', 1, 'Transporte desde Flores / Entrada preferencial a Tikal / Guía especializado / Linternas / Desayuno ligero / Café y agua caliente / Seguro de viaje', 'Propinas / Almuerzo / Gastos personales', 'Tikal', 'arqueologico', 1, 'activo', 2),
('Semuc Champey - Joya Natural', 'semuc-champey', 'Explora los impresionantes lagos de turquesa en medio de la selva, donde puedes nadar en aguas cristalinas naturales.', 'Descubre uno de los tesoros naturales más impresionantes de Guatemala: Semuc Champey. Este lugar mágico está formado por una serie de pozas naturales de agua turquesa cristalina, perfectas para nadar y relajarse en medio de la selva virgen.', 75.00, 'Día completo', 1, 'Transporte 4x4 / Entrada a Semuc Champey / Tubing por el río / Almuerzo típico / Guía local / Agua y refrigerios', 'Propinas / Equipo de snorkel / Gastos en cuevas / Compras personales', 'Semuc Champey', 'naturaleza', 1, 'activo', 3),
('Yaxhá - Templo Verde', 'yaxha', 'Explora este sitio arqueológico menos concurrido donde la naturaleza y las ruinas se funden en un entorno único.', 'Si buscas una experiencia más íntima y menos turística que Tikal, Yaxhá es el destino perfecto. Este sitio arqueológico, ubicado en las profundidades de la selva de Petén, ofrece una experiencia única donde la naturaleza ha recuperado su espacio.', 95.00, 'Día completo', 1, 'Transporte desde Flores / Entrada a Yaxhá y Laguneta / Guía especializado / Almuerzo tipo picnic / Barca para cruzar / Agua y refrigerios', 'Propinas / Gastos personales / Compras en el sitio', 'Yaxhá', 'arqueologico', 0, 'activo', 4),
('Aventura 360', 'aventura-360', 'Combina múltiples actividades de aventura en un solo día: tubing, cuevas, tirolinas y naturaleza extrema.', '¿Estás listo para la aventura extrema? Este tour está diseñado para los amantes de la adrenalina que quieren vivir una experiencia 360 completa en Petén.', 135.00, 'Día completo', 1, 'Transporte 4x4 / Instructor de aventuras / Equipo de seguridad / Almuerzo tipo picnic / Agua y snacks / Seguro de aventura', 'Propinas / Fotos y videos / Compras personales', 'Petén', 'aventura', 1, 'activo', 5),
('Turismo Comunitario Maya', 'turismo-comunitario', 'Vive la cultura maya de cerca con comunidades locales: gastronomía, tradiciones, ceremonias y hospitalidad.', 'Esta experiencia única te permitirá conectar profundamente con la cultura maya de Petén a través de un programa de turismo comunitario diseñado para beneficiar directamente a las comunidades locales.', 110.00, 'Día completo', 1, 'Transporte desde Flores / Guía comunitario bilingüe / Todas las actividades / 3 comidas típicas / Materiales para talleres', 'Propinas personales / Compras de artesanías / Gastos adicionales', 'Comunidades Mayas', 'cultura', 1, 'activo', 6);

-- --------------------------------------------------------
-- Datos iniciales: Testimonios
-- --------------------------------------------------------
INSERT INTO `testimonios` (`nombre`, `pais`, `tour_realizado`, `testimonio`, `calificacion`, `destacado`, `estado`) VALUES
('María Fernanda López', 'México', 'Tikal Clásico', 'Una experiencia inolvidable. Ver el amanecer en Tikal fue algo que siempre recordaré. El guía conocía cada detalle de la historia maya.', 5, 1, 'aprobado'),
('Carlos Mendoza', 'España', 'Aventura 360', 'Petén es impresionante. El tour de aventura superó todas mis expectativas. Muy recomendado para los que buscan adrenalina.', 5, 1, 'aprobado'),
('Ana Lucía Torres', 'Argentina', 'Semuc Champey', 'Las pozas de Semuc Champey son como un sueño. El agua turquesa, la selva alrededor... una experiencia que todos deberían vivir.', 5, 1, 'aprobado'),
('James Wilson', 'Estados Unidos', 'Yaxhá - Templo Verde', 'Yaxhá tiene una energía especial. Mucho menos turistas que Tikal, pero igual de impresionante. La laguna es espectacular.', 4, 0, 'aprobado');

-- --------------------------------------------------------
-- Datos iniciales: Posts de blog
-- --------------------------------------------------------
INSERT INTO `posts` (`titulo`, `slug`, `resumen`, `contenido`, `categoria_id`, `destacado`, `estado`, `fecha_publicacion`) VALUES
('Guía completa para visitar Tikal en 2026', 'guia-completa-tikal-2026', 'Todo lo que necesitas saber para visitar Tikal: horarios, entradas, mejores épocas, qué llevar y consejos de expertos.', '<p>Tikal es el sitio arqueológico más emblemático de Guatemala y una de las ciudades mayas más importantes de toda Mesoamérica. Aquí te traemos una guía completa para que tu visita sea inolvidable.</p><h2>Mejor época para visitar</h2><p>La temporada seca (noviembre a abril) es ideal. Sin embargo, la temporada verde (mayo a octubre) ofrece una selva más exuberante y menos turistas.</p><h2>Qué llevar</h2><ul><li>Ropa ligera y cómoda</li><li>Repelente de mosquitos</li><li>Protector solar</li><li>Agua (mínimo 1.5L por persona)</li><li>Calzado cerrado y cómodo</li><li>Binoculares para observar aves</li></ul><h2>Horarios</h2><p>El parque abre de 6:00 a 18:00. El tour de amanecer inicia a las 4:00.</p>', 3, 1, 'publicado', '2026-01-15 08:00:00'),
('Los 5 mejores miradores de Petén', 'mejores-miradores-peten', 'Descubre los miradores naturales más impresionantes de Petén para vistas panorámicas inolvidables.', '<p>Petén no solo es selva y ruinas arqueológicas. También es hogar de algunos de los miradores naturales más impresionantes de Guatemala. Aquí te presentamos nuestros favoritos.</p><p>1. <strong>Templo IV (Tikal)</strong> - El mirador más famoso, con vistas que se extienden por kilómetros de selva.</p><p>2. <strong>Cerro El Tigre (Yaxhilan)</strong> - Vistas espectaculares del río Usumacinta.</p><p>3. <strong>Mirador de la Cruz (Flores)</strong> - La mejor vista del Lago Petén Itzá.</p>', 5, 0, 'publicado', '2026-02-20 10:00:00'),
('Gastronomía maya: sabores que debes probar', 'gastronomia-maya-sabores', 'Los platillos típicos de la región maya que no puedes dejar de probar en tu visita a Petén.', '<p>La gastronomía de Petén es un reflejo de su rica herencia cultural maya combinada con influencias coloniales. Estos son los platillos que debes probar:</p><h2>Pepián</h2><p>Un guiso espeso de carne con verduras y especias, considerado el plato nacional de Guatemala.</p><h2>Kak\'ik</h2><p>Sopa de pavo con achiote y especias mayas tradicionales.</p><h2>Tamales</h2><p>Rellenos de carne, verduras o frijoles, envueltos en hojas de plátano.</p>', 6, 0, 'publicado', '2026-03-10 09:00:00');

