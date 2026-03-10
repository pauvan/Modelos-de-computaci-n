<?php
// retornar siempre JSON y mostrar errores durante el desarrollo
header("Content-Type: application/json; charset=utf-8");

// habilitar reporte de errores para debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

$hostDB = "localhost";
$nameDB = "mercado_db";
$userDB = "paula_user";
$passDB = "pauvan120";

try {
    $hostPDO = "mysql:host=$hostDB;dbname=$nameDB;charset=utf8";
    $myPDO = new PDO($hostPDO, $userDB, $passDB, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $accion = $_POST['accion'] ?? $_GET['accion'] ?? null;
    if (!$accion) {
        echo json_encode(['error' => 'No se indicó ninguna acción']);
        exit;
    }

    switch ($accion) {
        case 'agregar':
            // descripción es opcional; usar NULL si no se envía
            $sql = "INSERT INTO productos (nombre, descripcion, precio, cantidad) VALUES (?, ?, ?, ?)";
            $stmt = $myPDO->prepare($sql);
            $stmt->execute([
                $_POST['nombre'],
                $_POST['descripcion'] ?? null,
                $_POST['precio'],
                $_POST['cantidad']
            ]);
            echo json_encode(['status' => 'ok']);
            break;

        case 'editar':
            $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, cantidad=? WHERE id=?";
            $stmt = $myPDO->prepare($sql);
            $stmt->execute([
                $_POST['nombre'],
                $_POST['descripcion'] ?? null,
                $_POST['precio'],
                $_POST['cantidad'],
                $_POST['id']
            ]);
            echo json_encode(['status' => 'ok']);
            break;

        case 'eliminar':
            $sql = "DELETE FROM productos WHERE id=?";
            $stmt = $myPDO->prepare($sql);
            $stmt->execute([$_POST['id']]);
            echo json_encode(['status' => 'ok']);
            break;

        case 'listar':
            $stmt = $myPDO->query("SELECT * FROM productos");
            $result = $stmt->fetchAll();
            echo json_encode($result);
            break;

        default:
            echo json_encode(['error' => 'Acción desconocida: ' . $accion]);
    }
} catch (PDOException $e) {
    // enviar mensaje de error en formato JSON en caso de fallo en la BD
    echo json_encode(['error' => $e->getMessage()]);
}
