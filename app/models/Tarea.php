<?php
class Tarea {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function crear($datos) {
        $sql = "INSERT INTO tareas (id_proyecto, nombre, descripcion, prioridad, 
                id_asignado_a, id_creador) 
                VALUES (:id_proyecto, :nombre, :descripcion, :prioridad, 
                :id_asignado_a, :id_creador)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_proyecto' => $datos['id_proyecto'],
            ':nombre' => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':prioridad' => $datos['prioridad'] ?? 'Media',
            ':id_asignado_a' => $datos['id_asignado_a'] ?? null,
            ':id_creador' => $datos['id_creador']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    public function obtenerTodas() {
        $sql = "SELECT t.*, p.nombre as proyecto_nombre, 
                u.nombre as asignado_nombre, u.apellido as asignado_apellido 
                FROM tareas t 
                LEFT JOIN proyectos p ON t.id_proyecto = p.id_proyecto 
                LEFT JOIN usuarios u ON t.id_asignado_a = u.id_usuario 
                ORDER BY t.fecha_asignacion DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function obtenerPorProyecto($id_proyecto) {
        $sql = "SELECT t.*, u.nombre as asignado_nombre, u.apellido as asignado_apellido 
                FROM tareas t 
                LEFT JOIN usuarios u ON t.id_asignado_a = u.id_usuario 
                WHERE t.id_proyecto = :id_proyecto 
                ORDER BY t.fecha_asignacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_proyecto' => $id_proyecto]);
        return $stmt->fetchAll();
    }
    
    public function obtenerPorEmpleado($id_empleado) {
        $sql = "SELECT t.*, p.nombre as proyecto_nombre 
                FROM tareas t 
                INNER JOIN proyectos p ON t.id_proyecto = p.id_proyecto 
                WHERE t.id_asignado_a = :id_empleado 
                ORDER BY t.estado ASC, t.fecha_asignacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_empleado' => $id_empleado]);
        return $stmt->fetchAll();
    }
    
    public function obtenerPorId($id) {
        $sql = "SELECT t.*, p.nombre as proyecto_nombre, 
                u.nombre as asignado_nombre, u.apellido as asignado_apellido 
                FROM tareas t 
                LEFT JOIN proyectos p ON t.id_proyecto = p.id_proyecto 
                LEFT JOIN usuarios u ON t.id_asignado_a = u.id_usuario 
                WHERE t.id_tarea = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function actualizar($id, $datos) {
        $sql = "UPDATE tareas SET nombre = :nombre, descripcion = :descripcion, 
                prioridad = :prioridad, estado = :estado, id_asignado_a = :id_asignado_a 
                WHERE id_tarea = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':nombre' => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':prioridad' => $datos['prioridad'],
            ':estado' => $datos['estado'],
            ':id_asignado_a' => $datos['id_asignado_a']
        ]);
    }
    
    public function completar($id, $comentario = null) {
        $sql = "UPDATE tareas SET estado = 'Completada', 
                fecha_completada = NOW(), comentario_empleado = :comentario 
                WHERE id_tarea = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':comentario' => $comentario
        ]);
    }
    
    public function eliminar($id) {
        $sql = "DELETE FROM tareas WHERE id_tarea = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    public function obtenerHistorial($id_empleado = null) {
        $sql = "SELECT t.*, p.nombre as proyecto_nombre, 
                u.nombre as asignado_nombre, u.apellido as asignado_apellido,
                TIMESTAMPDIFF(MINUTE, t.fecha_asignacion, t.fecha_completada) as duracion_minutos
                FROM tareas t 
                LEFT JOIN proyectos p ON t.id_proyecto = p.id_proyecto 
                LEFT JOIN usuarios u ON t.id_asignado_a = u.id_usuario 
                WHERE t.estado = 'Completada'";
        
        if ($id_empleado) {
            $sql .= " AND t.id_asignado_a = :id_empleado";
        }
        
        $sql .= " ORDER BY t.fecha_completada DESC";
        
        $stmt = $this->db->prepare($sql);
        
        if ($id_empleado) {
            $stmt->execute([':id_empleado' => $id_empleado]);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetchAll();
    }
    
    public function contarPorEstado() {
        $sql = "SELECT estado, COUNT(*) as total FROM tareas GROUP BY estado";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}