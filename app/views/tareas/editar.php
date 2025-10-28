<?php 
$title = 'Editar Tarea';
include '../app/views/layouts/header.php'; 
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Editar Tarea</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo APP_URL; ?>/tareas/editar?id=<?php echo $tarea['id_tarea']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Proyecto *</label>
                        <select name="id_proyecto" class="form-select" required>
                            <?php foreach ($proyectos as $proyecto): ?>
                                <option value="<?php echo $proyecto['id_proyecto']; ?>"
                                        <?php echo $tarea['id_proyecto'] == $proyecto['id_proyecto'] ? 'selected' : ''; ?>>
                                    <?php echo $proyecto['nombre']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre de la Tarea *</label>
                        <input type="text" name="nombre" class="form-control" 
                               value="<?php echo $tarea['nombre']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3"><?php echo $tarea['descripcion']; ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Prioridad *</label>
                            <select name="prioridad" class="form-select" required>
                                <option value="Baja" <?php echo $tarea['prioridad'] == 'Baja' ? 'selected' : ''; ?>>Baja</option>
                                <option value="Media" <?php echo $tarea['prioridad'] == 'Media' ? 'selected' : ''; ?>>Media</option>
                                <option value="Alta" <?php echo $tarea['prioridad'] == 'Alta' ? 'selected' : ''; ?>>Alta</option>
                                <option value="Urgente" <?php echo $tarea['prioridad'] == 'Urgente' ? 'selected' : ''; ?>>Urgente</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Estado *</label>
                            <select name="estado" class="form-select" required>
                                <option value="Pendiente" <?php echo $tarea['estado'] == 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                <option value="En_Progreso" <?php echo $tarea['estado'] == 'En_Progreso' ? 'selected' : ''; ?>>En Progreso</option>
                                <option value="Completada" <?php echo $tarea['estado'] == 'Completada' ? 'selected' : ''; ?>>Completada</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Asignar a</label>
                            <select name="id_asignado_a" class="form-select">
                                <option value="">Sin asignar</option>
                                <?php foreach ($empleados as $empleado): ?>
                                    <option value="<?php echo $empleado['id_usuario']; ?>"
                                            <?php echo $tarea['id_asignado_a'] == $empleado['id_usuario'] ? 'selected' : ''; ?>>
                                        <?php echo $empleado['nombre'] . ' ' . $empleado['apellido']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Actualizar Tarea
                        </button>
                        <a href="<?php echo APP_URL; ?>/tareas" class="btn btn-secondary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../app/views/layouts/footer.php'; ?>