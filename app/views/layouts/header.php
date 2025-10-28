<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Kronos'; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
        }
        .sidebar a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: all 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar text-white p-0">
                <div class="p-4">
                    <h4 class="fw-bold">⏱️ KRONOS</h4>
                    <hr class="text-white">
                    <p class="small mb-0"><?php echo Auth::user()['nombre']; ?></p>
                    <p class="small text-white-50"><?php echo Auth::user()['rol']; ?></p>
                </div>
                
                <nav>
                    <a href="<?php echo APP_URL; ?>/dashboard" class="<?php echo ($_SERVER['REQUEST_URI'] == '/kronos/public/dashboard') ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    
                    <a href="<?php echo APP_URL; ?>/proyectos">
                        <i class="bi bi-folder"></i> Proyectos
                    </a>
                    
                    <a href="<?php echo APP_URL; ?>/tareas">
                        <i class="bi bi-check2-square"></i> Tareas
                    </a>
                    
                    <?php if (Auth::isAdmin() || Auth::isJefe()): ?>
                        <a href="<?php echo APP_URL; ?>/reportes">
                            <i class="bi bi-graph-up"></i> Reportes
                        </a>
                    <?php endif; ?>
                    
                    <?php if (Auth::isAdmin()): ?>
                        <a href="<?php echo APP_URL; ?>/usuarios">
                            <i class="bi bi-people"></i> Usuarios
                        </a>
                    <?php endif; ?>
                    
                    <hr class="text-white">
                    
                    <a href="<?php echo APP_URL; ?>/logout">
                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                    </a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 p-4"