<?php

require_once 'db.php';

// Get user data from session
$user = $_SESSION['user'];

// Check if user is logged in
if (!$user) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    // Validate and sanitize input
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    // Check if user is admin
    if ($user['role'] !== 'admin' && $id) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('SELECT * FROM مواد');
    $stmt->execute();

    // Fetch data
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Output data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Handle POST request
if ($method === 'POST') {
    // Read input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO مواد (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->execute();

    // Output data
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Material created successfully'));
    exit;
}

// Handle PUT request
if ($method === 'PUT') {
    // Read input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Check if user is admin
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE مواد SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->execute();

    // Output data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Material updated successfully'));
    exit;
}

// Handle DELETE request
if ($method === 'DELETE') {
    // Validate and sanitize input
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    // Check if user is admin
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM مواد WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Output data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Material deleted successfully'));
    exit;
}

// Output error
http_response_code(405);
echo json_encode(array('error' => 'Method not allowed'));
exit;