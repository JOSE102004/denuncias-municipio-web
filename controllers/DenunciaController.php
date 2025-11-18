<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Denuncia.php';

class DenunciaController {
    private $db;
    private $denuncia;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->denuncia = new Denuncia($this->db);
    }

    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? trim($_GET['search']) : "";
        $per_page = 10;

        $denuncias = $this->denuncia->leer($page, $per_page, $search);
        $total = $this->denuncia->contar($search);
        $total_pages = ceil($total / $per_page);

        require_once __DIR__ . '/../views/denuncias/index.php';
    }

    public function crear() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->denuncia->titulo = $_POST['titulo'] ?? '';
            $this->denuncia->descripcion = $_POST['descripcion'] ?? '';
            $this->denuncia->ubicacion = $_POST['ubicacion'] ?? '';
            $this->denuncia->estado = $_POST['estado'] ?? '';
            $this->denuncia->ciudadano = $_POST['ciudadano'] ?? '';
            $this->denuncia->telefono_ciudadano = $_POST['telefono_ciudadano'] ?? '';

            if($this->denuncia->crear()) {
                header("Location: index.php?action=index&success=created");
                exit();
            } else {
                $error = "Error al crear la denuncia";
            }
        }
        require_once __DIR__ . '/../views/denuncias/form.php';
    }

    public function editar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if($id == 0) {
            header("Location: index.php?action=index");
            exit();
        }

        $this->denuncia->id = $id;

        // Si es una petición AJAX, devolver JSON
        if(isset($_GET['ajax']) && $_GET['ajax'] == '1') {
            if($this->denuncia->leerUno()) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'denuncia' => [
                        'id' => $this->denuncia->id,
                        'titulo' => $this->denuncia->titulo,
                        'descripcion' => $this->denuncia->descripcion,
                        'ubicacion' => $this->denuncia->ubicacion,
                        'estado' => $this->denuncia->estado,
                        'ciudadano' => $this->denuncia->ciudadano,
                        'telefono_ciudadano' => $this->denuncia->telefono_ciudadano,
                        'fecha_registro' => $this->denuncia->fecha_registro
                    ]
                ]);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Denuncia no encontrada']);
            }
            exit();
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->denuncia->titulo = $_POST['titulo'] ?? '';
            $this->denuncia->descripcion = $_POST['descripcion'] ?? '';
            $this->denuncia->ubicacion = $_POST['ubicacion'] ?? '';
            $this->denuncia->estado = $_POST['estado'] ?? '';
            $this->denuncia->ciudadano = $_POST['ciudadano'] ?? '';
            $this->denuncia->telefono_ciudadano = $_POST['telefono_ciudadano'] ?? '';

            if($this->denuncia->actualizar()) {
                header("Location: index.php?action=index&success=updated");
                exit();
            } else {
                $error = "Error al actualizar la denuncia";
            }
        } else {
            if(!$this->denuncia->leerUno()) {
                header("Location: index.php?action=index");
                exit();
            }
        }

        require_once __DIR__ . '/../views/denuncias/form.php';
    }

    public function eliminar() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            
            if($id > 0) {
                $this->denuncia->id = $id;
                if($this->denuncia->eliminar()) {
                    header("Location: index.php?action=index&success=deleted");
                    exit();
                }
            }
        }
        
        header("Location: index.php?action=index&error=delete_failed");
        exit();
    }
}
?>

