<?php 
$title = 'Editar Proyecto';
include '../app/views/layouts/header.php'; 
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Editar Proyecto</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo APP_URL; ?>/proyectos/editar?id=<?php echo $proyecto['id_proyecto']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Proyecto *</label>
                        <input type="text" name="nombre" class="form-control" 
                               value="<?php echo $proyecto['nombre']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="4"><?php echo $proyecto['descripcion']; ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de Inicio *</label>
                            <input type="date" name="fecha_inicio" class="form-control" 
                                   value="<?php echo $proyecto['fecha_inicio']; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de Fin</label>
                            <input type="date" name="fecha_fin" class="form-control" 
                                   value="<?php echo $proyecto['fecha_fin']; ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado *</label>
                            <select name="estado" class="form-select" required>
                                <option value="Planificación" <?php echo $proyecto['estado'] == 'Planificación' ? 'selected' : ''; ?>>Planificación</option>
                                <option value="En_Progreso" <?php echo $proyecto['estado'] == 'En_Progreso' ? 'selected' : ''; ?>>En Progreso</option>
                                <option value="Pausado" <?php echo $proyecto['estado'] == 'Pausado' ? 'selected' : ''; ?>>Pausado</option>
                                <option value="Completado" <?php echo $proyecto['estado'] == 'Completado' ? 'selected' : ''; ?>>Completado</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Progreso (%)</label>
                            <input type="number" name="progreso" class="form-control" 
                                   value="<?php echo $proyecto['progreso']; ?>" min="0" max="100">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5 class="mb-3">Asignar Empleados</h5>
                    <div class="mb-3">
                        <?php 
                        $asignadosIds = array_column($empleadosAsignados, 'id_usuario');
                        foreach ($empleados as $empleado): 
                        ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="empleados[]" value="<?php echo $empleado['id_usuario']; ?>"
                                       id="emp<?php echo $empleado['id_usuario']; ?>"
                                       <?php echo in_array($empleado['id_usuario'], $asignadosIds) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="emp<?php echo $empleado['id_usuario']; ?>">
                                    <?php echo $empleado['nombre'] . ' ' . $empleado['apellido']; ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Actualizar Proyecto
                        </button>
                        <a href="<?php echo APP_URL; ?>/proyectos" class="btn btn-secondary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../app/views/layouts/footer.php'; ?>