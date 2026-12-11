<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

$message = "";
$message_type = "";

// Save order when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = $_POST['customer_id'];

    $measurement_id = !empty($_POST['measurement_id'])
        ? $_POST['measurement_id'] : null;

    $item_description = $_POST['item_description'];
    $quantity = $_POST['quantity'];
    $order_date = $_POST['order_date'];

    $delivery_date = !empty($_POST['delivery_date'])
        ? $_POST['delivery_date'] : null;

    $total_amount = $_POST['total_amount'];
    $status = $_POST['status'];

    $sql = "INSERT INTO orders
    (customer_id, measurement_id, item_description, quantity,
    order_date, delivery_date, total_amount, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "iisissds",
            $customer_id,
            $measurement_id,
            $item_description,
            $quantity,
            $order_date,
            $delivery_date,
            $total_amount,
            $status
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Order registered successfully!";
            $message_type = "success";
        } else {
            $message = "Error saving order: " . mysqli_stmt_error($stmt);
            $message_type = "error";
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Error preparing order: " . mysqli_error($conn);
        $message_type = "error";
    }
}

// Get customers
$customers = mysqli_query($conn, "SELECT * FROM customers");

// Get measurements
$measurements = mysqli_query(
    $conn,
    "SELECT measurements.measurement_id, customers.full_name
     FROM measurements
     JOIN customers
     ON measurements.customer_id = customers.customer_id"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Order | TailorPro</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .form-container {
            max-width: 750