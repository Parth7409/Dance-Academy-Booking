<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $source_of_lead = $_POST['source_of_lead'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $admission_date = $_POST['admission_date'] ?? '';
    $fees = $_POST['fees'] ?? 0;
    $fees_submitted_date = $_POST['fees_submitted_date'] ?? '';
    $next_fee_date = $_POST['next_fee_date'] ?? '';
    $activity = isset($_POST['activity']) ? implode(',', $_POST['activity']) : '';

    if (empty($name) || empty($contact) || empty($admission_date)) {
        echo json_encode(['status' => 'error', 'message' => 'Required fields are missing']);
        exit;
    }

    try {
        $sql = "INSERT INTO leads (name, source_of_lead, contact, admission_date, fees, fees_submitted_date, next_fee_date, activity)
                VALUES (:name, :source_of_lead, :contact, :admission_date, :fees, :fees_submitted_date, :next_fee_date, :activity)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':source_of_lead' => $source_of_lead,
            ':contact' => $contact,
            ':admission_date' => $admission_date,
            ':fees' => $fees,
            ':fees_submitted_date' => $fees_submitted_date,
            ':next_fee_date' => $next_fee_date,
            ':activity' => $activity
        ]);

        echo json_encode(['status' => 'success', 'message' => 'Data saved successfully']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>