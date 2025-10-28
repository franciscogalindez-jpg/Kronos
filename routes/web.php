<?php
// Sistema de rutas
$request = $_SERVER['REQUEST_URI'];
$base = '/kronos/public';
$request = str_replace($base, '', $request);
$request = strtok($request, '?');

// Rutas públicas
switch ($request) {
    case '':
    case '/':
    case '/login':
        $controller = new AuthController();
        $controller->login();
        break;
    
    case '/register':
        $controller = new AuthController();
        $controller->register();
        break;
    
    case '/logout':
        $controller = new AuthController();
        $controller->logout();
        break;
    
    // Dashboard
    case '/dashboard':
        Auth::requireLogin();
        $controller = new DashboardController();
        $controller->index();
        break;
    
    // Proyectos
    case '/proyectos':
        Auth::requireLogin();
        $controller = new ProyectoController();
        $controller->index();
        break;
    
    case '/proyectos/crear':
        Auth::requireRole(['Administrador', 'Jefe_Proyectos']);
        $controller = new ProyectoController();
        $controller->crear();
        break;
    
    case '/tareas/editar':
        Auth::requireRole(['Administrador', 'Jefe_Proyectos']);
        $controller = new TareaController();
        $controller->editar();
        break;

    case '/tareas/eliminar':
        Auth::requireRole(['Administrador', 'Jefe_Proyectos']);
        $controller = new TareaController();
        $controller->eliminar();
        break;
    
    // Tareas
    case '/tareas':
        Auth::requireLogin();
        $controller = new TareaController();
        $controller->index();
        break;
    
    case '/tareas/crear':
        Auth::requireRole(['Administrador', 'Jefe_Proyectos']);
        $controller = new TareaController();
        $controller->crear();
        break;
    
    case '/tareas/completar':
        Auth::requireLogin();
        $controller = new TareaController();
        $controller->completar();
        break;
        
    
    // Usuarios (solo admin)
    case '/usuarios':
        Auth::requireRole(['Administrador']);
        $controller = new UsuarioController();
        $controller->index();
        break;
    
    case '/usuarios/crear':
        Auth::requireRole(['Administrador']);
        $controller = new UsuarioController();
        $controller->crear();
        break;
    
    case '/usuarios/editar':
        Auth::requireRole(['Administrador']);
        $controller = new UsuarioController();
        $controller->editar();
        break;
    
    case '/usuarios/eliminar':
        Auth::requireRole(['Administrador']);
        $controller = new UsuarioController();
        $controller->eliminar();
        break;
    
    // Reportes
    case '/reportes':
        Auth::requireRole(['Administrador', 'Jefe_Proyectos']);
        $controller = new ReporteController();
        $controller->index();
        break;
    
    default:
        http_response_code(404);
        echo "Página no encontrada - 404";
        break;
        
}