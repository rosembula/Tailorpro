<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

$sql = "SELECT orders.*, customers.full_name
        FROM orders
        JOIN customers
        ON orders.customer_id = customers.customer_id
        ORDER BY orders.order_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Orders | TailorPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .orders-container {
            padding: 30px;
        }

        .orders-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .orders-header h1 {
            color: #29243d;
        }

        .add-order-btn {
            background: #6c4ab6;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .add-order-btn:hover {
            background: #52368f;
        }

        .orders-table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        .orders-table th {
            background: #29243d;
            color: white;
            padding: 14px;
            text-align: left;
        }

        .orders-table td {
            padding: 13px;
            border-bottom: 1px solid #eee;
        }

        .orders-table tr:hover {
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

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            color: #6c4ab6;
            text-decoration: none;
            font-weight: bold;
        }

        .empty-message {
            text-align: center;
            padding: 25px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="orders-container">

    <div class="orders-header">
        <h1><i class="fa-solid fa-scissors"></i> Customer Orders</h1>

        <a href="add.php" class="add-order-btn">
            <i class="fa-solid fa-plus"></i> Register New Order
        </a>
    </div>

    <div class="orders-table-container">

        <table class="orders-table">

            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Item Description</th>
                <th>Quantity</th>
                <th>Order Date</th>
                <th>Delivery Date</th>
                <th>Total Amount (KSh)</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php