<?php
// WordPress AJAX contact form processing
add_action('wp_ajax_contact_form', 'handle_contact_form');
add_action('wp_ajax_nopriv_contact_form', 'handle_contact_form');

function handle_contact_form() {
    // Set content type for JSON response
    header('Content-Type: application/json');
    
    // Database credentials
    $db_host = 'localhost';
    $db_port = 3306;
    $db_user = 'webcraft_me';
    $db_pass = 'tegKCe7GNg@puqR'; // MySQL password
    $db_name = 'webcraft_contact';

    // Get POST data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Validate input
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['success' => false, 'error' => 'All fields are required.']);
        wp_die();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Invalid email address.']);
        wp_die();
    }

    // Connect to database
    $mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);
    if ($mysqli->connect_errno) {
        echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . $mysqli->connect_error]);
        wp_die();
    }

    // Create table if it doesn't exist
    $create_table = "CREATE TABLE IF NOT EXISTS contact_submissions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $mysqli->query($create_table);

    // Prepare and execute insert statement
    $stmt = $mysqli->prepare("INSERT INTO contact_submissions (name, email, message, submitted_at) VALUES (?, ?, ?, NOW())");
    if (!$stmt) {
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $mysqli->error]);
        $mysqli->close();
        wp_die();
    }
    $stmt->bind_param('sss', $name, $email, $message);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Thank you for contacting us!']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to submit your message: ' . $stmt->error]);
    }
    $stmt->close();
    $mysqli->close();
    wp_die();
}


