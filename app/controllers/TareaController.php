<?php
class TareaController {
    private $tareaModel;
    private $proyectoModel;
    private $usuarioModel;
    
    public function __construct() {
        $this->tareaModel = new Tarea();
        $this->proyectoModel = new Proyecto();
        $this->usuarioModel = new Usuario();
    }
    
    public function index() {
        $user = Auth::user();
        
        if (Auth::isEmpleado()) {
            $tareas = $this->tareaModel->obtenerPorEmpleado($user['id']);
        } else {
            $tareas = $this->tareaModel->obtenerTodas();
        }
        
        require_once '../app/views/tareas/index.php';
    }
    
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'id_proyecto' => $_POST['id_proyecto'] ?? null,
                'nombre' => Validator::sanitize($_POST['nombre'] ?? ''),
                'descripcion' => Validator::sanitize($_POST['descripcion'] ?? ''),
                'prioridad' => $_POST['prioridad'] ?? 'Media',
                'id_asignado_a' => $_POST['id_asignado_a'] ?? null,
                'id_creador' => Auth::id()
            ];
            
            if ($this->tareaModel->crear($datos)) {
                Session::setFlash('success', 'Tarea creada exitosamente');
                header('Location: ' . APP_URL . '/tareas');
                exit;
            }
        }
        
        $proyectos = $this->proyectoModel->obtenerTodos();
        $empleados = $this->usuarioModel->obtenerPorRol('Empleado');
        
        require_once '../app/views/tareas/crear.php';
    }
    
    public function completar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_tarea'] ?? null;
            $comentario = Validator::sanitize($_POST['comentario'] ?? '');
            
            if ($id && $this->tareaModel->completar($id, $comentario)) {
                Session::setFlash('success', 'Tarea completada exitosamente');
            }
        }
        
        header('Location: ' . APP_URL . '/tareas');
        exit;
    }
public function eliminar() {
    $id = $_GET['id'] ?? null;
    
    if ($id && $this->tareaModel->eliminar($id)) {
        Session::setFlash('success', 'Tarea eliminada exitosamente');
    }
    
    header('Location: ' . APP_URL . '/tareas');
    exit;
}
public function editar() {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        header('Location: ' . APP_URL . '/tareas');
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $datos = [
            'nombre' => Validator::sanitize($_POST['nombre'] ?? ''),
            'descripcion' => Validator::sanitize($_POST['descripcion'] ?? ''),
            'prioridad' => $_POST['prioridad'] ?? 'Media',
            'estado' => $_POST['estado'] ?? 'Pendiente',
            'id_asignado_a' => $_POST['id_asignado_a'] ?? null
        ];
        
        if ($this->tareaModel->actualizar($id, $datos)) {
            Session::setFlash('success', 'Tarea actualizada exitosamente');
            header('Location: ' . APP_URL . '/tareas');
            exit;
        }
    }
    
    $tarea = $this->tareaModel->obtenerPorId($id);
    $proyectos = $this->proyectoModel->obtenerTodos();
    $empleados = $this->usuarioModel->obtenerPorRol('Empleado');
    
    require_once '../app/views/tareas/editar.php';
}
}