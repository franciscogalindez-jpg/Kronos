<?php
class Usuario {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function crear($datos) {
        $sql = "INSERT INTO usuarios (nombre, apellido, correo, contrasena, rol, foto_perfil) 
                VALUES (:nombre, :apellido, :correo, :contrasena, :rol, :foto_perfil)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre' => $datos['nombre'],
            ':apellido' => $datos['apellido'],
            ':correo' => $datos['correo'],
            ':contrasena' => password_hash($datos['contrasena'], PASSWORD_DEFAULT),
            ':rol' => $datos['rol'],
            ':foto_perfil' => $datos['foto_perfil'] ?? null
        ]);
        
        return $this->db->lastInsertId();
    }
    
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM usuarios WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function obtenerPorCorreo($correo) {
        $sql = "SELECT * FROM usuarios WHERE correo = :correo AND estado = 'Activo'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        return $stmt->fetch();
    }
    
    public function obtenerTodos() {
        $sql = "SELECT id_usuario, nombre, apellido, correo, rol, foto_perfil, 
                       fecha_creacion, estado FROM usuarios ORDER BY fecha_creacion DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function obtenerPorRol($rol) {
        $sql = "SELECT id_usuario, nombre, apellido, correo FROM usuarios 
                WHERE rol = :rol AND estado = 'Activo' ORDER BY nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':rol' => $rol]);
        return $stmt->fetchAll();
    }
    
    public function actualizar($id, $datos) {
        $sql = "UPDATE usuarios SET nombre = :nombre, apellido = :apellido, 
                correo = :correo, rol = :rol";
        
        $params = [
            ':id' => $id,
            ':nombre' => $datos['nombre'],
            ':apellido' => $datos['apellido'],
            ':correo' => $datos['correo'],
            ':rol' => $datos['rol']
        ];
        
        if (!empty($datos['contrasena'])) {
            $sql .= ", contrasena = :contrasena";
            $params[':contrasena'] = password_hash($datos['contrasena'], PASSWORD_DEFAULT);
        }
        
        $sql .= " WHERE id_usuario = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    public function eliminar($id) {
        $sql = "UPDATE usuarios SET estado = 'Inactivo' WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    public function contarPorRol() {
        $sql = "SELECT rol, COUNT(*) as total FROM usuarios 
                WHERE estado = 'Activo' GROUP BY rol";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}