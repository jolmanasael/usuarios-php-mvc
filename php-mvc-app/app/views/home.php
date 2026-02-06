<?php
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$userName = $_SESSION['user_name'] ?? '';
?>

<div class="hero">
    <?php if ($isLoggedIn): ?>
        <h1>¡Hola, <?php echo htmlspecialchars($userName); ?>!</h1>
        <p>Bienvenido de vuelta a tu panel de administración. Gestiona los usuarios desde aquí.</p>
        <a href="?controller=user&action=index" class="btn btn-primary btn-lg">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 0.5rem;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            Gestionar Usuarios
        </a>
    <?php else: ?>
        <h1>Bienvenido a MVC PHP</h1>
        <p>Una aplicación completa con arquitectura MVC desarrollada en PHP puro sin dependencias externas.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="?controller=auth&action=login" class="btn btn-primary btn-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 0.5rem;"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                Iniciar Sesión
            </a>
            <a href="?controller=auth&action=register" class="btn btn-success btn-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 0.5rem;"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                Crear Cuenta
            </a>
        </div>
    <?php endif; ?>
</div>

<div class="features">
    <div class="feature">
        <h3>Modelo</h3>
        <p>Capa de acceso a datos con PDO, patrón Singleton para la conexión y operaciones CRUD genéricas.</p>
    </div>
    <div class="feature">
        <h3>Vista</h3>
        <p>Sistema de plantillas con layouts, extracción de variables y soporte para vistas parciales.</p>
    </div>
    <div class="feature">
        <h3>Controlador</h3>
        <p>Gestión de peticiones, validación de datos, mensajes flash y protección CSRF.</p>
    </div>
    <div class="feature">
        <h3>Características</h3>
        <p>CRUD completo, validaciones, contraseñas hasheadas, diseño responsive y código organizado.</p>
    </div>
</div>
