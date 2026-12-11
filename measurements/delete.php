<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

if (!isset($_GET['id'])) {
    die("Measurement ID missing.");
}

$id = (int) $_GET['id'];

if ($id <= 0) {
    die("Invalid measurement ID.");
}

$sql = "DELETE FROM measurements WHERE measurement_id=?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: view.php");
        exit;
    } else {
        echo "Measurement not found.";
    }

} else {
    echo "Error deleting measurements: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
?>