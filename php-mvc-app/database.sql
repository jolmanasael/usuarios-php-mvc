--
-- Base de datos: mvc_app
-- Estructura para aplicación MVC PHP
--

CREATE DATABASE IF NOT EXISTS mvc_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mvc_app;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--


CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `tel` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`, `tel`) VALUES
(1, 'JOLMAN ASAEL', 'jolman@jolman.com', '$2b$12$ftF6P3LKBzX40wipZFYE2eVM2ySgN9fUPO78zInkOhWIB8K179sSG', '2026-02-06 14:31:33', '2026-02-06 15:30:48', ''),
(3, 'manuel espinoza', 'manuel@espinoza.com', '$2y$10$5iW3TzS6VzBMYLvKB8Pe5.Ep.h5pIR0TFnDV0lHOkx4TXEqehk3ly', '2026-02-06 15:10:30', '2026-02-06 15:30:01', '7777-7777');

--
-- Las contraseñas de inicio de sesion son:
-- Correo electrónico: jolman@jolman.com
-- Contraseña: jadmin123

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

