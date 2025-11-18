<?php
session_start();

// Router simple
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

require_once __DIR__ . '/controllers/DenunciaController.php';

$controller = new DenunciaController();

switch($action) {
    case 'index':
        $controller->index();
        break;
    case 'crear':
        $controller->crear();
        break;
    case 'editar':
        $controller->editar();
        break;
    case 'eliminar':
        $controller->eliminar();
        break;
    default:
        $controller->index();
        break;
}
?>

