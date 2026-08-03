<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['id'])) {
    // Get user ID and role
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['user_role'];

    // Check if user is admin
    if ($user_role !== 'admin' && $_GET['id'] !== $user_id) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get appointment by ID
    $stmt = $pdo->prepare('SELECT * FROM مواعيد WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $appointment = $stmt->fetch();

    // Return appointment data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($appointment);
    exit;
}

// Handle POST request
if (isset($input['title'], $input['date'], $input['time'])) {
    // Validate input data
    if (!preg_match('/^[a-zA-Z0-9\s]+$/', $input['title'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid title'));
        exit;
    }

    // Sanitize input data
    $title = $pdo->quote($input['title']);
    $date = $pdo->quote($input['date']);
    $time = $pdo->quote($input['time']);

    // Insert new appointment
    $stmt = $pdo->prepare('INSERT INTO مواعيد (title, date, time) VALUES (:title, :date, :time)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':time', $time);
    $stmt->execute();

    // Return new appointment ID
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $pdo->lastInsertId()));
    exit;
}

// Handle PUT request
if (isset($input['id'], $input['title'], $input['date'], $input['time'])) {
    // Get user ID and role
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['user_role'];

    // Check if user is admin
    if ($user_role !== 'admin' && $input['id'] !== $user_id) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input data
    if (!preg_match('/^[a-zA-Z0-9\s]+$/', $input['title'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid title'));
        exit;
    }

    // Sanitize input data
    $title = $pdo->quote($input['title']);
    $date = $pdo->quote($input['date']);
    $time = $pdo->quote($input['time']);

    // Update appointment
    $stmt = $pdo->prepare('UPDATE مواعيد SET title = :title, date = :date, time = :time WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':time', $time);
    $stmt->execute();

    // Return updated appointment data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $input['id'], 'title' => $input['title'], 'date' => $input['date'], 'time' => $input['time']));
    exit;
}

// Handle DELETE request
if (isset($_GET['id'])) {
    // Get user ID and role
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['user_role'];

    // Check if user is admin
    if ($user_role !== 'admin' && $_GET['id'] !== $user_id) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete appointment
    $stmt = $pdo->prepare('DELETE FROM مواعيد WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();

    // Return success message
    http_response_code(204);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Appointment deleted successfully'));
    exit;
}

// Return error message
http_response_code(405);
echo json_encode(array('error' => 'Method not allowed'));
exit;