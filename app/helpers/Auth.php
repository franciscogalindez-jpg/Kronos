<?php
class Auth {
    public static function check() {
        return Session::exists('usuario_id');
    }
    
    public static function user() {
        if (self::check()) {
            return [
                'id' => Session::get('usuario_id'),
                'nombre' => Session::get('usuario_nombre'),
                'apellido' => Session::get('usuario_apellido'),
                'rol' => Session::get('usuario_rol'),
                'correo' => Session::get('usuario_correo')
            ];
        }
        return null;
    }
    
    public static function id() {
        return Session::get('usuario_id');
    }
    
    public static function requireLogin() {
        if (!self::check()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
    }
    
    public static function requireRole($roles) {
        self::requireLogin();
        
        $userRole = Session::get('usuario_rol');
        if (!in_array($userRole, (array)$roles)) {
            http_response_code(403);
            die('Acceso denegado. No tienes permisos para acceder a esta página.');
        }
    }
    
    public static function isAdmin() {
        return self::check() && Session::get('usuario_rol') === 'Administrador';
    }
    
    public static function isJefe() {
        return self::check() && Session::get('usuario_rol') === 'Jefe_Proyectos';
    }
    
    public static function isEmpleado() {
        return self::check() && Session::get('usuario_rol') === 'Empleado';
    }
}