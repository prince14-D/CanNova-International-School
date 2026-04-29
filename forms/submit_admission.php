<?php
// forms/submit_admission.php

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize inputs
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $date_of_birth = filter_input(INPUT_POST, 'date_of_birth', FILTER_SANITIZE_SPECIAL_CHARS);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_SPECIAL_CHARS);
    $parent_name = filter_input(INPUT_POST, 'parent_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS);
    $class_applying = filter_input(INPUT_POST, 'class_applying', FILTER_SANITIZE_SPECIAL_CHARS);

    // Basic validation
    if (!$full_name || !$date_of_birth || !$gender || !$parent_name || !$phone || !$email || !$address || !$class_applying) {
        die("Invalid input. Please go back and fill all required fields correctly.");
    }

    try {
        // Updated table and column names to match admissions table
        $stmt = $pdo->prepare("INSERT INTO admissions (student_name, dob, gender, parent_name, phone, email, address, class) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $date_of_birth, $gender, $parent_name, $phone, $email, $address, $class_applying]);
        
        $application_id = $pdo->lastInsertId();

        // Redirect to success page with ID for form download
        header("Location: ../success_admission.php?id=" . $application_id);
        exit();
    } catch (PDOException $e) {
        // Log error and show user-friendly message
        error_log($e->getMessage());
        die("An error occurred while saving your application. Please try again later.");
    }
} else {
    header("Location: ../admissions.php");
    exit();
}
?>
