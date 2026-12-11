<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $order_id = $_POST['order_id'];
    $amount_paid = $_POST['amount_paid'];
    $payment_method = $_POST['payment_method'];
    $reference_number = $_POST['reference_number'];

    $payment_date = !empty($_POST['payment_date'])
        ? str_replace('T', ' ', $_POST['payment_date']) . ':00'
        : date('Y-m-d H:i:s');

    $sql = "INSERT INTO payments
            (order_id, amount_paid, payment_method, payment_date, reference_number)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "idsss",
            $order_id,
            $amount_paid,
            $payment_method,
            $payment_date,
            $reference_number
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Payment recorded successfully!";
            $message_type = "success";
        } else {
            $message = "Error recording payment: " . mysqli_stmt_error($stmt);
            $message_type = "error";
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Error preparing payment: " . mysqli_error($conn);
        $message_type = "error";
    }
}

// Get orders
$orders = mysqli_query(
    $conn,
    "SELECT orders.order_id, orders.item_description, customers.full_name
     FROM orders
     JOIN customers ON orders.customer_id = customers.customer_id
     ORDER BY orders.order_id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Payment | TailorPro</title>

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
            box-shadow: 0 3px 