<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

if (!isset($_GET['id'])) {
    die("Payment ID is missing.");
}

$id = (int) $_GET['id'];

if ($id <= 0) {
    die("Invalid payment ID.");
}

$message = "";

// Get existing payment
$sql = "SELECT * FROM payments WHERE payment_id=?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$payment = mysqli_fetch_assoc($result);

if (!$payment) {
    die("Payment not found.");
}

// Update payment
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $order_id = $_POST['order_id'];
    $amount_paid = $_POST['amount_paid'];
    $payment_method = $_POST['payment_method'];
    $reference_number = $_POST['reference_number'];

    $payment_date = !empty($_POST['payment_date'])
        ? str_replace('T', ' ', $_POST['payment_date']) . ':00'
        : date('Y-m-d H:i:s');

    $sql = "UPDATE payments SET
            order_id=?,
            amount_paid=?,
            payment_method=?,
            payment_date=?,
            reference_number=?
            WHERE payment_id=?";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "idsssi",
            $order_id,
            $amount_paid,
            $payment_method,
            $payment_date,
            $reference_number,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: view.php");
            exit;
        } else {
            $message = "Error updating payment: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Error preparing update: " . mysqli_error($conn);
    }
}

// Get orders
$orders = mysqli_query(
    $conn,
    "SELECT orders.order_id, orders.item_description, customers.full_name
     FROM orders
     JOIN customers ON orders.customer_id = customers.customer_id"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Payment | TailorPro</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .form-container {
            max-width: 750px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        .form-container h1 {
            color: #29243d;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #29243d;
        }

        .form-group input,
        .form-group select {
            width