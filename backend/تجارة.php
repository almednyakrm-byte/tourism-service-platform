<?php
require_once 'db.php';

// Get user role and authentication status
$userRole = $_SESSION['userRole'];
$authenticated = $_SESSION['authenticated'];

// Check if user is authenticated and authorized
if (!$authenticated || ($userRole != 'admin' && $_SERVER['REQUEST_METHOD'] == 'PUT' || $_SERVER['REQUEST_METHOD'] == 'DELETE')) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    try {
        // Prepare SQL query to select all records
        $stmt = $pdo->prepare("SELECT * FROM تجارة");
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return HTTP response with application/json Content-Type header
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($data);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Validate input data
        if (!isset($inputData['name']) || !isset($inputData['description'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input data'));
            exit;
        }
        
        // Sanitize input data
        $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
        $description = filter_var($inputData['description'], FILTER_SANITIZE_STRING);
        
        // Prepare SQL query to insert new record
        $stmt = $pdo->prepare("INSERT INTO تجارة (name, description) VALUES (:name, :description)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->execute();
        
        // Return HTTP response with application/json Content-Type header
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record created successfully'));
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    try {
        // Validate input data
        if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['description'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input data'));
            exit;
        }
        
        // Sanitize input data
        $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);
        $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
        $description = filter_var($inputData['description'], FILTER_SANITIZE_STRING);
        
        // Prepare SQL query to update existing record
        $stmt = $pdo->prepare("UPDATE تجارة SET name = :name, description = :description WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->execute();
        
        // Return HTTP response with application/json Content-Type header
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record updated successfully'));
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    try {
        // Validate input data
        if (!isset($inputData['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input data'));
            exit;
        }
        
        // Sanitize input data
        $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);
        
        // Prepare SQL query to delete existing record
        $stmt = $pdo->prepare("DELETE FROM تجارة WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        // Return HTTP response with application/json Content-Type header
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record deleted successfully'));
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}