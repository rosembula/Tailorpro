<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

// Check whether payment ID exists
if (!isset($_GET['id'])) {
    die("Payment ID is missing.");
}

$id = (int) $_GET['id'];

if ($id <= 0) {
    die("Invalid payment ID.");
}

// Delete payment using prepared statement
$sql = "DELETE FROM payments WHERE payment_id=?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Error preparing deletion: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {

        mysqli_stmt_close($stmt);

        header("Location: view.php");
        exit;

    } else {
        echo "Payment not found.";
    }

} else {
    echo "Error deleting payment: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
?>