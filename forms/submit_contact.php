<?php
// forms/submit_contact.php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!$name || !$email || !$message) {
        die("Invalid input. Please go back and fill all fields correctly.");
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);

        // Success redirect (can be to a success page or back with query param)
        header("Location: ../contact.php?status=success");
        exit();
    } catch (PDOException $e) {
        error_log($e->getMessage());
        die("An error occurred. Please try again later.");
    }
} else {
    header("Location: ../contact.php");
    exit();
}
?>
