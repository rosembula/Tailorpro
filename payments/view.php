<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

$sql = "SELECT payments.*, orders.item_description,
               customers.full_name
        FROM payments
        JOIN orders ON payments.order_id = orders.order_id
        JOIN customers ON orders.customer_id = customers.customer_id
        ORDER BY payments.payment_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Payments | TailorPro</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .payments-container {
            padding: 30px;
        }

        .payments-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .payments-header h1 {
            color: #29243d;
        }

        .add-payment-btn {
            background: #6c4ab6;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .add-payment-btn:hover {
            background: #52368f;
        }

        .payments-table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .payments-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .payments-table th {
            background: #29243d;
            color: white;
            padding: 14px;
            text-align: left;
        }

        .payments-table td {
            padding: 13px;
            border-bottom: 1px solid #eee;
        }

        .payments-table tr:hover {
            background: #f8f5ff;
        }

        .edit-btn {
            color: #6c4ab6;
            text-decoration: none;
            font-weight: bold;
        }

        .delete-btn {
            color: #dc3545;
            text-decoration: none;
            font-weight: bold;
        }

        .empty-message {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            color: #6c4ab6;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="payments-container">

    <div class="payments-header">

        <h1>
            <i class="fa-solid fa-money-bill-wave"></i>
            Customer Payments
        </h1>

        <a href="add.php" class="add-payment-btn">
            <i class="fa-solid fa-plus"></i> Record New Payment
        </a>

    </div>

    <div class="payments-table-container">

        <table class="payments-table">

            <tr>
                <th>Payment ID</th>
                <th>Customer</th>
                <th>Order</th>
                <th>Amount Paid</th>
                <th>Payment Method</th>
                <th>Payment Date</th>
                <th