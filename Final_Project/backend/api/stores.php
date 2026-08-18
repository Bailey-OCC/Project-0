<?php

require_once __DIR__ . '/../lib/database.php';

header("Content-Type: application/json");

$pdo = Database::connect();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {

    $stmt = $pdo->query(
        "SELECT id, name, created_at
         FROM stores
         ORDER BY name"
    );

    $stores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($stores);
}

elseif ($method === 'POST') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['name']) || trim($data['name']) === '') {
        http_response_code(400);

        echo json_encode([
            "error" => "Store name is required"
        ]);

        exit;
    }

    $name = trim($data['name']);

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO stores (name)
             VALUES (:name)"
        );

        $stmt->execute([
            ':name' => $name
        ]);

        http_response_code(201);

        echo json_encode([
            "id" => $pdo->lastInsertId(),
            "name" => $name
        ]);

    } catch (PDOException $e) {

        http_response_code(400);

        echo json_encode([
            "error" => "A store with that name already exists"
        ]);
    }
}

elseif ($method === 'DELETE') {

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
        http_response_code(400);

        echo json_encode([
            "error" => "Invalid store ID"
        ]);

        exit;
    }

    $stmt = $pdo->prepare(
        "DELETE FROM stores
         WHERE id = :id"
    );

    $stmt->execute([
        ':id' => $id
    ]);

    if ($stmt->rowCount() === 0) {

        http_response_code(404);

        echo json_encode([
            "error" => "Store not found"
        ]);

        exit;
    }

    echo json_encode([
        "message" => "Store deleted successfully"
    ]);
}

else {

    http_response_code(405);

    echo json_encode([
        "error" => "Method not allowed"
    ]);
}