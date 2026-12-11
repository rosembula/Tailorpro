<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

if (!isset($_GET['id'])) {
    die("Order ID is missing.");
}

$id = (int) $_GET['id'];

if ($id <= 0) {
    die("Invalid order ID.");
}

$message = "";

// Get existing order
$sql = "SELECT * FROM orders WHERE order_id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    die("Order not found.");
}

// Update order when form is submitted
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

    $sql = "UPDATE orders SET
            customer_id=?,
            measurement_id=?,
            item_description=?,
            quantity=?,
            order_date=?,
            delivery_date=?,
            total_amount=?,
            status=?
            WHERE order_id=?";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "iisissdsi",
            $customer_id,
            $measurement_id,
            $item_description,
            $quantity,
            $order_date,
            $delivery_date,
            $total_amount,
            $status,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: view.php");
            exit;
        } else {
            $message = "Error updating order: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Error preparing update: " . mysqli_error($conn);
    }
}

// Get customers
$customers = mysqli_query($conn, "SELECT * FROM customers");

// Get measurements
$measurements = mysqli_query(
    $conn,
    "SELECT measurements.measurement_id,
            customers.full_name
     FROM measurements
     JOIN customers
     ON measurements.customer_id = customers.customer_id"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Order | TailorPro</title>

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
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #29243d;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px