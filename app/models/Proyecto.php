<?php
class Proyecto {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function crear($datos) {
        $sql = "INSERT INTO proyectos (nombre, descripcion, fecha_inicio, fecha_fin, estado, id_creador) 
                VALUES (:nombre, :descripcion, :fecha_inicio, :fecha_fin, :estado, :id_creador)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre' => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':fecha_inicio' => $datos['fecha_inicio'],
            ':fecha_fin' => $datos['fecha_fin'],
            ':estado' => $datos['estado'] ?? 'Planificación',
            ':id_creador' => $datos['id_creador']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    public function obtenerTodos() {
        $sql = "SELECT p.*, u.nombre as creador_nombre, u.apellido as creador_apellido 
                FROM proyectos p 
                LEFT JOIN usuarios u ON p.id_creador = u.id_usuario 
                ORDER BY p.fecha_creacion DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function obtenerPorId($id) {
        $sql = "SELECT p.*, u.nombre as creador_nombre, u.apellido as creador_apellido 
                FROM proyectos p 
                LEFT JOIN usuarios u ON p.id_creador = u.id_usuario 
                WHERE p.id_proyecto = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function obtenerPorEmpleado($id_empleado) {
        $sql = "SELECT DISTINCT p.*, u.nombre as creador_nombre, u.apellido as creador_apellido 
                FROM proyectos p 
                INNER JOIN proyecto_empleados pe ON p.id_proyecto = pe.id_proyecto 
                LEFT JOIN usuarios u ON p.id_creador = u.id_usuario 
                WHERE pe.id_empleado = :id_empleado 
                ORDER BY p.fecha_creacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_empleado' => $id_empleado]);
        return $stmt->fetchAll();
    }
    
    public function actualizar($id, $datos) {
        $sql = "UPDATE proyectos SET nombre = :nombre, descripcion = :descripcion, 
                fecha_inicio = :fecha_inicio, fecha_fin = :fecha_fin, 
                estado = :estado, progreso = :progreso 
                WHERE id_proyecto = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':nombre' => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':fecha_inicio' => $datos['fecha_inicio'],
            ':fecha_fin' => $datos['fecha_fin'],
            ':estado' => $datos['estado'],
            ':progreso' => $datos['progreso'] ?? 0
        ]);
    }
    
    public function eliminar($id) {
        $sql = "DELETE FROM proyectos WHERE id_proyecto = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    public function asignarEmpleado($id_proyecto, $id_empleado) {
        $sql = "INSERT INTO proyecto_empleados (id_proyecto, id_empleado) 
                VALUES (:id_proyecto, :id_empleado)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_proyecto' => $id_proyecto,
            ':id_empleado' => $id_empleado
        ]);
    }
    
    public function desasignarEmpleado($id_proyecto, $id_empleado) {
        $sql = "DELETE FROM proyecto_empleados 
                WHERE id_proyecto = :id_proyecto AND id_empleado = :id_empleado";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_proyecto' => $id_proyecto,
            ':id_empleado' => $id_empleado
        ]);
    }
    
    public function obtenerEmpleados($id_proyecto) {
        $sql = "SELECT u.id_usuario, u.nombre, u.apellido, u.correo 
                FROM usuarios u 
                INNER JOIN proyecto_empleados pe ON u.id_usuario = pe.id_empleado 
                WHERE pe.id_proyecto = :id_proyecto";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_proyecto' => $id_proyecto]);
        return $stmt->fetchAll();
    }
    
    public function contarPorEstado() {
        $sql = "SELECT estado, COUNT(*) as total FROM proyectos GROUP BY estado";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}