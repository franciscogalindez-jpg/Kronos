<?php
class UsuarioController {
    private $usuarioModel;
    
    public function __construct() {
        $this->usuarioModel = new Usuario();
    }
    
    public function index() {
        $usuarios = $this->usuarioModel->obtenerTodos();
        require_once '../app/views/usuarios/index.php';
    }
    
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombre' => Validator::sanitize($_POST['nombre'] ?? ''),
                'apellido' => Validator::sanitize($_POST['apellido'] ?? ''),
                'correo' => Validator::sanitize($_POST['correo'] ?? ''),
                'contrasena' => $_POST['contrasena'] ?? '',
                'rol' => $_POST['rol'] ?? 'Empleado',
                'foto_perfil' => null
            ];
            
            // Subir foto si existe
            if (!empty($_FILES['foto_perfil']['name'])) {
                $upload_dir = '../public/uploads/';
                $file_name = time() . '_' . $_FILES['foto_perfil']['name'];
                $upload_file = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $upload_file)) {
                    $datos['foto_perfil'] = $file_name;
                }
            }
            
            if ($this->usuarioModel->crear($datos)) {
                Session::setFlash('success', 'Usuario creado exitosamente');
                header('Location: ' . APP_URL . '/usuarios');
                exit;
            }
        }
        
        require_once '../app/views/usuarios/crear.php';
    }
    
    public function editar() {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: ' . APP_URL . '/usuarios');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombre' => Validator::sanitize($_POST['nombre'] ?? ''),
                'apellido' => Validator::sanitize($_POST['apellido'] ?? ''),
                'correo' => Validator::sanitize($_POST['correo'] ?? ''),
                'rol' => $_POST['rol'] ?? 'Empleado',
                'contrasena' => $_POST['contrasena'] ?? ''
            ];
            
            if ($this->usuarioModel->actualizar($id, $datos)) {
                Session::setFlash('success', 'Usuario actualizado exitosamente');
                header('Location: ' . APP_URL . '/usuarios');
                exit;
            }
        }
        
        $usuario = $this->usuarioModel->obtenerPorId($id);
        require_once '../app/views/usuarios/editar.php';
    }
    
    public function eliminar() {
        $id = $_GET['id'] ?? null;
        
        if ($id && $this->usuarioModel->eliminar($id)) {
            Session::setFlash('success', 'Usuario eliminado exitosamente');
        }
        
        header('Location: ' . APP_URL . '/usuarios');
        exit;
    }
}