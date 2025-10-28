<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kronos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-card p-5">
                    <div class="text-center mb-4">
                        <h1 class="fw-bold text-primary">⏱️ KRONOS</h1>
                        <p class="text-muted">Gestión de Proyectos y Tareas</p>
                    </div>
                    
                    <?php if (Session::getFlash('error')): ?>
                        <div class="alert alert-danger"><?php echo Session::getFlash('error'); ?></div>
                    <?php endif; ?>
                    
                    <?php if (Session::getFlash('success')): ?>
                        <div class="alert alert-success"><?php echo Session::getFlash('success'); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="<?php echo APP_URL; ?>/login">
                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="contrasena" class="form-control" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Iniciar Sesión
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            Usuario demo: admin@kronos.com | Contraseña: admin123
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>