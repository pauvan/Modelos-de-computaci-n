<?php
header("Content-Type: application/json");

$hostDB = "localhost";
$nameDB = "mercado_db";
$userDB = "paula_user";
$passDB = "pauvan120";

$hostPDO = "mysql:host=$hostDB;dbname=$nameDB;charset=utf8";
$myPDO = new PDO($hostPDO, $userDB, $passDB);

$accion = $_POST['accion'] ?? $_GET['accion'] ?? null;


if($accion === "agregar"){    //agregar
    $sql = "INSERT INTO productos (nombre, precio, cantidad)
            VALUES (?, ?, ?)";
    $stmt = $myPDO->prepare($sql);
    $stmt->execute([
        $_POST['nombre'],
        $_POST['precio'],
        $_POST['cantidad']
    ]);

    echo json_encode(["status" => "ok"]);
    exit;
}


if($accion === "editar"){   //editar
    $sql = "UPDATE productos
            SET nombre=?, precio=?, cantidad=?
            WHERE id=?";
    $stmt = $myPDO->prepare($sql);
    $stmt->execute([
        $_POST['nombre'],
        $_POST['precio'],
        $_POST['cantidad'],
        $_POST['id']
    ]);

    echo json_encode(["status" => "ok"]);
    exit;
}


if($accion === "eliminar"){ //eliminar
    $sql = "DELETE FROM productos WHERE id=?";
    $stmt = $myPDO->prepare($sql);
    $stmt->execute([$_POST['id']]);

    echo json_encode(["status" => "ok"]);
    exit;
}


if($accion === "listar"){ //obtener productos
    $query = $myPDO->prepare("SELECT * FROM productos");
    $query->execute();
    $result = $query->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($result);
    exit;
}