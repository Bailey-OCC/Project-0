<?php

require_once __DIR__ . '/../lib/database.php';

header('Content-Type: application/json');
//Required to access from the frontend
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, DELETE, PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$pdo = Database::connect();

//Determines the requests Method
$method = $_SERVER['REQUEST_METHOD'];

/*
  GET /items
  Used to get a list of all items
*/
if ($method === 'GET' && !isset($_GET['id'])) {

    //Prepare SQL statement to retrieve the information on a specific item
    $stmt = $pdo->query(
        'SELECT id, store_id, name, quantity, checked, created_at
         FROM items
         ORDER BY store_id, name'
    );

    //Executes SQL statement
    $items = $stmt->fetchAll();

    echo json_encode($items);

    exit;
}

$itemId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

//Happens if no items belongs to the enter ID
if (!$itemId) {
    http_response_code(400);

    echo json_encode([
        'error' => 'Invalid item ID'
    ]);

    exit;
}

/*
  DELETE /items/{id}
  Used to Delete an item.
 */
if ($method === 'DELETE') {

    //Prepares statement to delete an item from the database
    $stmt = $pdo->prepare(
        'DELETE FROM items
         WHERE id = :id'
    );

    //Executes statement
    $stmt->execute([
        ':id' => $itemId
    ]);

    //Happens if the item requested to delete can't be found/doesn't exist
    if ($stmt->rowCount() === 0) {
        http_response_code(404);

        echo json_encode([
            'error' => 'Item not found'
        ]);

        exit;
    }

    //Item successfully deleted
    echo json_encode([
        'message' => 'Item deleted successfully'
    ]);

    exit;
}

/*
  PUT /items/{id}
  Used to Update an item's name, quantity, and checked status.
 */
if ($method === 'PUT') {

    //Reads the JSON and converts it into php so it can be read
    $data = json_decode(file_get_contents('php://input'), true);

    //JSON was incorrect
    if (!is_array($data)) {
        http_response_code(400);

        echo json_encode([
            'error' => 'Invalid JSON'
        ]);

        exit;
    }

    //Checks to make sure an item name is provided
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

    //Checks to make sure a quantity is provided
    if (!isset($data['quantity'])) {
        http_response_code(400);

        echo json_encode([
            'error' => 'Quantity is required'
        ]);

        exit;
    }

    if (!isset($data['checked'])) {
        http_response_code(400);

        echo json_encode([
            'error' => 'Checked status is required'
        ]);

        exit;
    }

    $name = trim($data['name']);
    $quantity = $data['quantity'];
    $checked = $data['checked'];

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

    if ($quantity < 1) {
        http_response_code(400);

        echo json_encode([
            'error' => 'Quantity must be at least 1'
        ]);

        exit;
    }

    // Accept true/false or 1/0 for checked.
    if (is_bool($checked)) {
        $checked = $checked ? 1 : 0;
    } elseif ($checked === 0 || $checked === 1) {
        $checked = (int)$checked;
    } elseif ($checked === '0' || $checked === '1') {
        $checked = (int)$checked;
    } else {
        http_response_code(400);

        echo json_encode([
            'error' => 'Checked must be true or false'
        ]);

        exit;
    }

    $stmt = $pdo->prepare(
        'UPDATE items
         SET name = :name,
             quantity = :quantity,
             checked = :checked
         WHERE id = :id'
    );

    $stmt->execute([
        ':name' => $name,
        ':quantity' => $quantity,
        ':checked' => $checked,
        ':id' => $itemId
    ]);

    if ($stmt->rowCount() === 0) {

        // Checks whether the item actually exists.
        // rowCount can be 0 when the submitted values are already the current values.
        $checkStmt = $pdo->prepare(
            'SELECT id FROM items WHERE id = :id'
        );

        $checkStmt->execute([
            ':id' => $itemId
        ]);

        if (!$checkStmt->fetch()) {
            http_response_code(404);

            echo json_encode([
                'error' => 'Item not found'
            ]);

            exit;
        }
    }

    $getStmt = $pdo->prepare(
        'SELECT id, store_id, name, quantity, checked, created_at
         FROM items
         WHERE id = :id'
    );

    $getStmt->execute([
        ':id' => $itemId
    ]);

    $item = $getStmt->fetch();

    echo json_encode($item);

    exit;
}

http_response_code(405);

echo json_encode([
    'error' => 'Method not allowed'
]);