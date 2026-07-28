<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/projects' => array('GET', 'POST'),
    '/projects/:id' => array('GET', 'PUT', 'DELETE')
);

// Parse route and method
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];
$parts = explode('/', $uri);
$parts = array_filter($parts);
$route = '/' . implode('/', $parts);

// Check if route and method are valid
if (!isset($routes[$route]) || !in_array($method, $routes[$route])) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Validate and sanitize input data
if ($method === 'POST' || $method === 'PUT') {
    $project = array(
        'name' => isset($input['name']) ? trim($input['name']) : '',
        'description' => isset($input['description']) ? trim($input['description']) : '',
        'status' => isset($input['status']) ? trim($input['status']) : ''
    );

    // Check if project name is valid
    if (empty($project['name'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid project name'));
        exit;
    }
}

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);

// Handle GET request
if ($method === 'GET') {
    if ($route === '/projects') {
        // Get all projects
        $stmt = $db->prepare('SELECT * FROM projects');
        $stmt->execute();
        $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($projects);
    } elseif (isset($parts[1])) {
        // Get project by ID
        $id = (int) $parts[1];
        $stmt = $db->prepare('SELECT * FROM projects WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $project = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($project) {
            echo json_encode($project);
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Project not found'));
        }
    }
}

// Handle POST request
if ($method === 'POST') {
    // Insert new project
    $stmt = $db->prepare('INSERT INTO projects (name, description, status) VALUES (:name, :description, :status)');
    $stmt->bindParam(':name', $project['name']);
    $stmt->bindParam(':description', $project['description']);
    $stmt->bindParam(':status', $project['status']);
    $stmt->execute();
    http_response_code(201);
    echo json_encode(array('message' => 'Project created successfully'));
}

// Handle PUT request
if ($method === 'PUT') {
    // Update project
    $id = (int) $parts[1];
    $stmt = $db->prepare('UPDATE projects SET name = :name, description = :description, status = :status WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $project['name']);
    $stmt->bindParam(':description', $project['description']);
    $stmt->bindParam(':status', $project['status']);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(array('message' => 'Project updated successfully'));
}

// Handle DELETE request
if ($method === 'DELETE') {
    // Delete project
    $id = (int) $parts[1];
    $stmt = $db->prepare('DELETE FROM projects WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(204);
    echo json_encode(array('message' => 'Project deleted successfully'));
}

// Close database connection
$db = null;

// Set response headers
header('Content-Type: application/json');