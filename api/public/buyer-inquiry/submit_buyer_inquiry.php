<?php
/**
 * Buyer Inquiry Submission Endpoint
 * 
 * Handles buyer interest form submissions from the frontend.
 * 
 * Flow:
 * 1. Validate incoming JSON payload
 * 2. Check if client exists by email (reuse if found)
 * 3. If client doesn't exist, create new client record
 * 4. Create buyer_inquiry record with client_id and property_id
 * 5. Return success/error response
 */

// Include database connection
require_once __DIR__ . '/../../../config/db.php';


// Set JSON response header
header('Content-Type: application/json');

// Check request method (must be POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed. Use POST.'
    ]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input structure
if (!$input || !isset($input['client']) || !isset($input['inquiry'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid payload structure'
    ]);
    exit;
}

// Extract client and inquiry data
$client = $input['client'];
$inquiry = $input['inquiry'];

// ========================================
// VALIDATION
// ========================================

// Validate required client fields
if (empty($client['first_name'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Client first_name is required'
    ]);
    exit;
}

if (empty($client['last_name'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Client last_name is required'
    ]);
    exit;
}

if (empty($client['contact_email'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Client contact_email is required'
    ]);
    exit;
}

// Validate required inquiry fields
if (empty($inquiry['property_id'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Inquiry property_id is required'
    ]);
    exit;
}

// ========================================
// STEP 1: Check if client exists by email
// ========================================

$check_client_stmt = $conn->prepare(
    "SELECT client_id FROM client WHERE contact_email = ?"
);

if (!$check_client_stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $conn->error
    ]);
    exit;
}

$check_client_stmt->bind_param('s', $client['contact_email']);
$check_client_stmt->execute();
$result = $check_client_stmt->get_result();

$client_id = null;

if ($result->num_rows > 0) {
    // Client exists - reuse their ID
    $row = $result->fetch_assoc();
    $client_id = $row['client_id'];
} else {
    // ========================================
    // STEP 2: Create new client record
    // ========================================
    
    $insert_client_stmt = $conn->prepare(
        "INSERT INTO client (first_name, middle_name, last_name, contact_email, contact_number, role, source, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
    );

    if (!$insert_client_stmt) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Database error: ' . $conn->error
        ]);
        exit;
    }

    // Prepare values
    $first_name = $client['first_name'];
    $middle_name = $client['middle_name'] ?? '';
    $last_name = $client['last_name'];
    $contact_email = $client['contact_email'];
    $contact_number = $client['contact_number'] ?? '';
    $role = 'buyer';
    $source = 'buyer_form';

    // Bind parameters
    $insert_client_stmt->bind_param(
        'sssssss',
        $first_name,
        $middle_name,
        $last_name,
        $contact_email,
        $contact_number,
        $role,
        $source
    );

    // Execute insert
    if (!$insert_client_stmt->execute()) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Failed to create client record: ' . $insert_client_stmt->error
        ]);
        exit;
    }

    $client_id = $insert_client_stmt->insert_id;
    $insert_client_stmt->close();
}

$check_client_stmt->close();

// ========================================
// STEP 3: Create buyer_inquiry record
// ========================================

$insert_inquiry_stmt = $conn->prepare(
    "INSERT INTO buyer_inquiry (client_id, property_id, message, status, created_at)
     VALUES (?, ?, ?, ?, NOW())"
);

if (!$insert_inquiry_stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $conn->error
    ]);
    exit;
}

// Prepare values
$property_id = (int)$inquiry['property_id'];
$message = $inquiry['message'] ?? '';
$status = 'new';

// Bind parameters
$insert_inquiry_stmt->bind_param(
    'isss',
    $client_id,
    $property_id,
    $message,
    $status
);

// Execute insert
if (!$insert_inquiry_stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to create buyer inquiry: ' . $insert_inquiry_stmt->error
    ]);
    exit;
}

$inquiry_id = $insert_inquiry_stmt->insert_id;
$insert_inquiry_stmt->close();

// ========================================
// SUCCESS RESPONSE
// ========================================

http_response_code(201);
echo json_encode([
    'success' => true,
    'message' => 'Buyer inquiry submitted successfully',
    'data' => [
        'client_id' => $client_id,
        'inquiry_id' => $inquiry_id
    ]
]);

// Close database connection
$conn->close();
