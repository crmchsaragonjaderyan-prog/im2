<?php
session_start();


require_once("../connection.php");
require_once("../classes/patient.php");

$patient = new Patient($conn);

if (isset($_POST["add_patient"])) {
 
    $first_name   = trim($_POST["first_name"] ?? '');
    $last_name    = trim($_POST["last_name"] ?? '');
    $gender       = trim($_POST["gender"] ?? '');
    $age          = isset($_POST["age"]) ? (int)$_POST["age"] : 0;
    $email        = trim($_POST["email"] ?? '');
    $user_address = trim($_POST["user_address"] ?? '');

    // Basic validation
    if (empty($first_name) || empty($last_name)) {
        header("Location: ../index.php?error=" . urlencode("First and Last name are required."));
        exit();
    }

    try {
    
        $res = $patient->addPatients($first_name, $last_name, $gender, $age, $email, $user_address);

        if ($res) {
            header("Location: ../index.php?status=success");
            exit();
        } else {
            header("Location: ../index.php?error=" . urlencode("Failed to add patient."));
            exit();
        }

    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        header("Location: ../index.php?error=" . urlencode("A database error occurred."));
        exit();
    } catch (Exception $e) {
        error_log("General Error: " . $e->getMessage());
        header("Location: ../index.php?error=" . urlencode($e->getMessage()));
        exit();
    }

} else {
   
    header("Location: ../index.php");
    exit();
}
?>