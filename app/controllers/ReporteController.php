<?php
class ReporteController {
    private $tareaModel;
    private $proyectoModel;
    
    public function __construct() {
        $this->tareaModel = new Tarea();
        $this->proyectoModel = new Proyecto();
    }
    
    public function index() {
        $historial = $this->tareaModel->obtenerHistorial();
        $proyectos = $this->proyectoModel->obtenerTodos();
        
        require_once '../app/views/reportes/index.php';
    }
}