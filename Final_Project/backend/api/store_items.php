<?php

require_once __DIR__ . '/../lib/database.php';

header('Content-Type: application/json');
//Required to access from the frontend
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$pdo = Database::connect();

//Determins the Method
$method = $_SERVER['REQUEST_METHOD'];

//Finds the Store with the ID used in the request
$storeId = filter_input(INPUT_GET, 'store_id', FILTER_VALIDATE_INT);

///Happens if no store with that ID was found in the database
if (!$storeId) {
    http_response_code(400);

    echo json_encode([
        'error' => 'Invalid store ID'
    ]);

    exit;
}

/*
  GET /stores/{id}/items
  Get all items belonging to a store.
  This lets us essentially display the items that contain the foreign key of said store.
 */
if ($method === 'GET') {

    //Prepared SQL statement
    $stmt = $pdo->prepare(
        'SELECT id, store_id, name, quantity, checked, created_at
         FROM items
         WHERE store_id = :store_id
         ORDER BY name'
    );

    //Executes prepared statement using the inputted store ID
    $stmt->execute([
        ':store_id' => $storeId
    ]);

    //Returns with a list of all that stores items
    $items = $stmt->fetchAll();

    echo json_encode($items);

    exit;
}

/*
  POST /stores/{id}/items
  Add a new item to a store.
 */
if ($method === 'POST') {

    //Reads the JSON and converts it into php so it can be used to create a new item in the store in the database
    $data = json_decode(file_get_contents('php://input'), true);

    //If the json is formatted incorrently it fails
    if (!is_array($data)) {
        http_response_code(400);

        echo json_encode([
            'error' => 'Invalid JSON'
        ]);

        exit;
    }

    //Checks to make sure the json contained the necessary information to create the item
    if (
        !isset($data['name']) ||
        trim($data['name']) === ''
    ) {
        http_response_code(400);

        echo json_encode([
            'error' => 'Item name is required'
        ]);

        exit;
    }

    //Removes blank space
    $name = trim($data['name']);

    $quantity = $data['quantity'] ?? 1;

    //Checks to see if the quantity is a positive number
    if (
        !is_int($quantity) &&
        !ctype_digit((string)$quantity)
    ) {
        http_response_code(400);

        echo json_encode([
            'error' => 'Quantity must be a positive integer'
        ]);

        exit;
    }

    $quantity = (int)$quantity;

    //Makes sure the quantity value is at least 1
    if ($quantity < 1) {
        http_response_code(400);

        echo json_encode([
            'error' => 'Quantity must be at least 1'
        ]);

        exit;
    }

    // Checks to ensure the store exists
    $storeStmt = $pdo->prepare(
        'SELECT id FROM stores WHERE id = :id'
    );

    $storeStmt->execute([
        ':id' => $storeId
    ]);

    //Fails if the store ID doesn't exist
    if (!$storeStmt->fetch()) {
        http_response_code(404);

        echo json_encode([
            'error' => 'Store not found'
        ]);

        exit;
    }

    //Prepares the statement to add the item into the database
    $stmt = $pdo->prepare(
        'INSERT INTO items (store_id, name, quantity)
         VALUES (:store_id, :name, :quantity)'
    );

    //Executes statement with the data provided within the Method json
    $stmt->execute([
        ':store_id' => $storeId,
        ':name' => $name,
        ':quantity' => $quantity
    ]);

    http_response_code(201);

    //Shows the database entry for the just added item
    echo json_encode([
        'id' => (int)$pdo->lastInsertId(),
        'store_id' => $storeId,
        'name' => $name,
        'quantity' => $quantity,
        'checked' => 0
    ]);

    exit;
}

//Happens if Method used is not allowed
http_response_code(405);

echo json_encode([
    'error' => 'Method not allowed'
]);