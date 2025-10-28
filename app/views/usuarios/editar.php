<?php 
$title = 'Editar Usuario';
include '../app/views/layouts/header.php'; 
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Editar Usuario</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo APP_URL; ?>/usuarios/editar?id=<?php echo $usuario['id_usuario']; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" class="form-control" 
                                   value="<?php echo $usuario['nombre']; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Apellido *</label>
                            <input type="text" name="apellido" class="form-control" 
                                   value="<?php echo $usuario['apellido']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Correo Electrónico *</label>
                        <input type="email" name="correo" class="form-control" 
                               value="<?php echo $usuario['correo']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña</label>
                        <input type="password" name="contrasena" class="form-control">
                        <small class="text-muted">Dejar en blanco si no deseas cambiar la contraseña</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Rol *</label>
                        <select name="rol" class="form-select" required>
                            <option value="Empleado" <?php echo $usuario['rol'] == 'Empleado' ? 'selected' : ''; ?>>Empleado</option>
                            <option value="Jefe_Proyectos" <?php echo $usuario['rol'] == 'Jefe_Proyectos' ? 'selected' : ''; ?>>Jefe de Proyectos</option>
                            <option value="Administrador" <?php echo $usuario['rol'] == 'Administrador' ? 'selected' : ''; ?>>Administrador</option>
                        </select>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Actualizar Usuario
                        </button>
                        <a href="<?php echo APP_URL; ?>/usuarios" class="btn btn-secondary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../app/views/layouts/footer.php'; ?>