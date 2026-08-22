<?php

//Loads database class so file can connect to MySQL
require_once __DIR__ . '/../lib/database.php';

header("Content-Type: application/json");
//Required to access from the frontend
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

//Connect to MySQL
$pdo = Database::connect();

//Determines if the request is GET, POST, or DELETE
$method = $_SERVER['REQUEST_METHOD'];

//Happens if determined method was GET
if ($method === 'GET') {

    //SQL asking for the stores
    $stmt = $pdo->query(
        "SELECT id, name, created_at
         FROM stores
         ORDER BY name" //Displayed stores are sorted by name rather than id
    );

    //Converts database result into php array
    $stores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //Further converts said array into a json so it can be used by React and Postman
    echo json_encode($stores);
}

//Happens if instead determined method is POST
elseif ($method === 'POST') {

    //Reads the JSON and converts it into php so it can be used to create a new store in the database
    $data = json_decode(file_get_contents("php://input"), true);

    //Removes the unneccessary space from the beginning and end of the name
    //Checks if the name has anything left with that space removed
    if (!isset($data['name']) || trim($data['name']) === '') {
        http_response_code(400);

        echo json_encode([
            "error" => "Store name is required" //If the submitted name was nothing but blank space, it is rejected
        ]);

        exit;
    }

    //Removes the unneccessary space from the beginning and end of the name
    $name = trim($data['name']);

    //Attmepts to insert the new store into the database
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

        //If the store name already exists, adding it to the database will fail. This database only allows one of each store to exist within it
    } catch (PDOException $e) {

        http_response_code(400);

        echo json_encode([
            "error" => "A store with that name already exists"
        ]);
    }
}

//Happens if instead the determined method is DELETE
elseif ($method === 'DELETE') {

    //Finds the ID of the store to be deleted
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    //If there is no store with that ID it fails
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

//If determined method did not match any of the possible options, this happens, displaying and error message
else {

    http_response_code(405);

    echo json_encode([
        "error" => "Method not allowed"
    ]);
}