<?php
class DashboardController {
    private $proyectoModel;
    private $tareaModel;
    private $usuarioModel;
    
    public function __construct() {
        $this->proyectoModel = new Proyecto();
        $this->tareaModel = new Tarea();
        $this->usuarioModel = new Usuario();
    }
    
    public function index() {
        $user = Auth::user();
        $rol = $user['rol'];
        
        // Estadísticas según el rol
        if (Auth::isAdmin()) {
            $stats = [
                'proyectos' => $this->proyectoModel->contarPorEstado(),
                'tareas' => $this->tareaModel->contarPorEstado(),
                'usuarios' => $this->usuarioModel->contarPorRol()
            ];
            require_once '../app/views/admin/dashboard.php';
        } 
        elseif (Auth::isJefe()) {
            $stats = [
                'proyectos' => $this->proyectoModel->contarPorEstado(),
                'tareas' => $this->tareaModel->contarPorEstado()
            ];
            require_once '../app/views/jefe/dashboard.php';
        } 
        else {
            $proyectos = $this->proyectoModel->obtenerPorEmpleado($user['id']);
            $tareas = $this->tareaModel->obtenerPorEmpleado($user['id']);
            require_once '../app/views/empleado/dashboard.php';
        }
    }
}