<?php
class ProyectoController {
    private $proyectoModel;
    private $usuarioModel;
    
    public function __construct() {
        $this->proyectoModel = new Proyecto();
        $this->usuarioModel = new Usuario();
    }
    
    public function index() {
        $user = Auth::user();
        
        if (Auth::isEmpleado()) {
            $proyectos = $this->proyectoModel->obtenerPorEmpleado($user['id']);
        } else {
            $proyectos = $this->proyectoModel->obtenerTodos();
        }
        
        require_once '../app/views/proyectos/index.php';
    }
    
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombre' => Validator::sanitize($_POST['nombre'] ?? ''),
                'descripcion' => Validator::sanitize($_POST['descripcion'] ?? ''),
                'fecha_inicio' => $_POST['fecha_inicio'] ?? '',
                'fecha_fin' => $_POST['fecha_fin'] ?? '',
                'estado' => $_POST['estado'] ?? 'Planificación',
                'id_creador' => Auth::id()
            ];
            
            if ($this->proyectoModel->crear($datos)) {
                Session::setFlash('success', 'Proyecto creado exitosamente');
                header('Location: ' . APP_URL . '/proyectos');
                exit;
            }
        }
        
        require_once '../app/views/proyectos/crear.php';
    }
    
public function editar() {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        header('Location: ' . APP_URL . '/proyectos');
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $datos = [
            'nombre' => Validator::sanitize($_POST['nombre'] ?? ''),
            'descripcion' => Validator::sanitize($_POST['descripcion'] ?? ''),
            'fecha_inicio' => $_POST['fecha_inicio'] ?? '',
            'fecha_fin' => $_POST['fecha_fin'] ?? '',
            'estado' => $_POST['estado'] ?? 'Planificación',
            'progreso' => $_POST['progreso'] ?? 0
        ];
        
        if ($this->proyectoModel->actualizar($id, $datos)) {
            // Actualizar empleados asignados
            $empleadosActuales = $this->proyectoModel->obtenerEmpleados($id);
            $empleadosActualesIds = array_column($empleadosActuales, 'id_usuario');
            $empleadosNuevos = $_POST['empleados'] ?? [];
            
            // Desasignar empleados que ya no están
            foreach ($empleadosActualesIds as $empId) {
                if (!in_array($empId, $empleadosNuevos)) {
                    $this->proyectoModel->desasignarEmpleado($id, $empId);
                }
            }
            
            // Asignar nuevos empleados
            foreach ($empleadosNuevos as $empId) {
                if (!in_array($empId, $empleadosActualesIds)) {
                    $this->proyectoModel->asignarEmpleado($id, $empId);
                }
            }
            
            Session::setFlash('success', 'Proyecto actualizado exitosamente');
            header('Location: ' . APP_URL . '/proyectos');
            exit;
        }
    }
    
    $proyecto = $this->proyectoModel->obtenerPorId($id);
    $empleados = $this->usuarioModel->obtenerPorRol('Empleado');
    $empleadosAsignados = $this->proyectoModel->obtenerEmpleados($id);
    
    require_once '../app/views/proyectos/editar.php';
}
    
    public function eliminar() {
        $id = $_GET['id'] ?? null;
        
        if ($id && $this->proyectoModel->eliminar($id)) {
            Session::setFlash('success', 'Proyecto eliminado exitosamente');
        }
        
        header('Location: ' . APP_URL . '/proyectos');
        exit;
    }
}