<?php
class AuthController {
    private $usuarioModel;
    
    public function __construct() {
        $this->usuarioModel = new Usuario();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = Validator::sanitize($_POST['correo'] ?? '');
            $contrasena = $_POST['contrasena'] ?? '';
            
            if (!Validator::email($correo)) {
                Session::setFlash('error', 'Correo electrónico inválido');
                require_once '../app/views/auth/login.php';
                return;
            }
            
            $usuario = $this->usuarioModel->obtenerPorCorreo($correo);
            
            if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
                Session::set('usuario_id', $usuario['id_usuario']);
                Session::set('usuario_nombre', $usuario['nombre']);
                Session::set('usuario_apellido', $usuario['apellido']);
                Session::set('usuario_rol', $usuario['rol']);
                Session::set('usuario_correo', $usuario['correo']);
                
                header('Location: ' . APP_URL . '/dashboard');
                exit;
            } else {
                Session::setFlash('error', 'Credenciales incorrectas');
            }
        }
        
        require_once '../app/views/auth/login.php';
    }
    
    public function register() {
        // Opcional: Solo para demostración (desactiva en producción)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombre' => Validator::sanitize($_POST['nombre'] ?? ''),
                'apellido' => Validator::sanitize($_POST['apellido'] ?? ''),
                'correo' => Validator::sanitize($_POST['correo'] ?? ''),
                'contrasena' => $_POST['contrasena'] ?? '',
                'rol' => 'Empleado' // Por defecto empleado
            ];
            
            if ($this->usuarioModel->crear($datos)) {
                Session::setFlash('success', 'Usuario creado exitosamente');
                header('Location: ' . APP_URL . '/login');
                exit;
            }
        }
        
        require_once '../app/views/auth/register.php';
    }
    
    public function logout() {
        Session::destroy();
        header('Location: ' . APP_URL . '/login');
        exit;
    }
}