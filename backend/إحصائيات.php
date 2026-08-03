<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get user role
$userRole = $_SESSION['user_role'];

// Handle HTTP request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get all statistics
    $stmt = $pdo->prepare('SELECT * FROM statistics');
    $stmt->execute();
    $statistics = $stmt->fetchAll(PDO::FETCH_ASSOC);
    header('HTTP/1.1 200 OK');
    header('Content-Type: application/json');
    echo json_encode($statistics);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['value'])) {
        header('HTTP/1.1 400 Bad Request');
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }

    // Sanitize input data
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $value = filter_var($inputData['value'], FILTER_SANITIZE_NUMBER_INT);

    // Insert new statistic
    $stmt = $pdo->prepare('INSERT INTO statistics (name, value) VALUES (:name, :value)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':value', $value);
    if ($stmt->execute()) {
        header('HTTP/1.1 201 Created');
        echo json_encode(array('message' => 'Statistic created successfully'));
    } else {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => 'Failed to create statistic'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Get input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['value'])) {
        header('HTTP/1.1 400 Bad Request');
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }

    // Sanitize input data
    $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $value = filter_var($inputData['value'], FILTER_SANITIZE_NUMBER_INT);

    // Check if user is admin
    if ($userRole !== 'admin') {
        header('HTTP/1.1 403 Forbidden');
        echo json_encode(array('error' => 'You do not have permission to edit this statistic'));
        exit;
    }

    // Update existing statistic
    $stmt = $pdo->prepare('UPDATE statistics SET name = :name, value = :value WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':value', $value);
    if ($stmt->execute()) {
        header('HTTP/1.1 200 OK');
        echo json_encode(array('message' => 'Statistic updated successfully'));
    } else {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => 'Failed to update statistic'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Get input data
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['id'])) {
        header('HTTP/1.1 400 Bad Request');
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }

    // Sanitize input data
    $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);

    // Check if user is admin
    if ($userRole !== 'admin') {
        header('HTTP/1.1 403 Forbidden');
        echo json_encode(array('error' => 'You do not have permission to delete this statistic'));
        exit;
    }

    // Delete statistic
    $stmt = $pdo->prepare('DELETE FROM statistics WHERE id = :id');
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        header('HTTP/1.1 200 OK');
        echo json_encode(array('message' => 'Statistic deleted successfully'));
    } else {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => 'Failed to delete statistic'));
    }
} else {
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode(array('error' => 'Invalid HTTP request method'));
}