<?php
require "config.php";
// reply in JSON
header("Content-Type: application/json; charset=UTF-8");

$method = $_SERVER["REQUEST_METHOD"];    // GET, POST, PUT or DELETE
$id     = isset($_GET["id"]) ? (int) $_GET["id"] : null;   // ?id=1
// the JSON body sent by the client, as an array
$input  = json_decode(file_get_contents("php://input"), true);

// find one student by id (returns false if not found)
function findStudent($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

switch ($method) {
case "GET":                                   // read
    if (!$id) {
        $rows = $pdo->query("SELECT * FROM students")->fetchAll();
        echo json_encode($rows);
        break;
    }
    $row = findStudent($pdo, $id);
    if (!$row) {
        http_response_code(404);
        echo json_encode(["error" => "Student not found"]);
        break;
    }
    echo json_encode($row);
    break;

case "POST":                                  // create
    if (empty($input["name"]) || empty($input["programme"])) {
        http_response_code(400);
        echo json_encode(["error" => "name and programme are required"]);
        break;
    }
    $stmt = $pdo->prepare(
        "INSERT INTO students (name, programme, email, phone)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $input["name"],
        $input["programme"],
        $input["email"] ?? null,
        $input["phone"] ?? null
    ]);
    http_response_code(201);
    echo json_encode(["id" => (int) $pdo->lastInsertId(),
                      "message" => "Student created"]);
    break;

case "PUT":                                   // update
    if (!findStudent($pdo, $id)) {
        http_response_code(404);
        echo json_encode(["error" => "Student not found"]);
        break;
    }
    if (empty($input["name"]) || empty($input["programme"])) {
        http_response_code(400);
        echo json_encode(["error" => "name and programme are required"]);
        break;
    }
    $stmt = $pdo->prepare(
        "UPDATE students SET name = ?, programme = ?,
        email = ?, phone = ? WHERE id = ?"
    );

    $stmt->execute([
        $input["name"],
        $input["programme"],
        $input["email"] ?? null,
        $input["phone"] ?? null,
        $id
    ]);
    echo json_encode(["message" => "Student updated"]);
    break;

case "DELETE":                                // delete
    if (!findStudent($pdo, $id)) {
        http_response_code(404);
        echo json_encode(["error" => "Student not found"]);
        break;
    }
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    http_response_code(204);                  // success, no body
    break;

default:                                      // any other method
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
}
