<?php
require_once 'includes/auth.php';
require_once 'config/databaseconnection.php';

// Total customers
$customers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM customers")
)['total'];

// Total orders
$orders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders")
)['total'];
// Total measurements
$measurements = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM measurements")
)['total'];

// Pending orders
$pending = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status = 'Pending'")
)['total'];
// Orders in progress
$in_progress = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status = 'In Progress'")
)['total'];

// Completed orders
$completed = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status = 'Completed'")
)['total'];
// Delivered orders
$delivered = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status = 'Delivered'")
)['total'];

// Total payments received
$payments = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COALESCE(SUM(amount_paid), 0) AS total FROM payments")
)['total'];

// Total expenses
$expenses = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COALESCE(SUM(amount), 0) AS total FROM expenses")
)['total'];
// Business profit
$profit = $payments - $expenses;

// Outstanding balances
$balance = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT COALESCE(SUM(
            GREATEST(orders.total_amount - COALESCE(paid.total_paid, 0), 0)
        ), 0) AS total
        FROM orders
        LEFT JOIN (
            SELECT order_id, SUM(amount_paid) AS total_paid
            FROM payments
            GROUP BY order_id
        ) AS paid ON orders.order_id = paid.order_id
    ")
)['total'];

// Recent orders
$recent_orders = mysqli_query($conn, "
    SELECT orders.*, customers.full_name
    FROM orders
    JOIN customers ON orders.customer_id = customers.customer_id
    ORDER BY orders.order_id DESC
    LIMIT 5
");

?>

<!DOCTYPE html>
<html>
<head>
    <title>TailorPro Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="dashboard">

   <!-- SIDEBAR -->
<aside class="sidebar">

    <div class="logo">
        <i class="fa-solid fa-scissors"></i> TailorPro.
    </div>

    <h3>Main Menu</h3>

    <a href="index.php" class="active">
        <i class="fa-solid fa-house"></i>
        Dashboard
    </a>

    <a href="customers/view.php">
        <i class="fa-solid fa-users"></i>
        Customers
    </a>

    <a href="measurements/view.php">
        <i class="fa-solid fa-ruler"></i>
        Measurements
    </a>

    <a href="orders/view.php">
        <i class="fa-solid fa-scissors"></i>
        Orders
    </a>

    <a href="payments/view.php">
        <i class="fa-solid fa-money-bill-wave"></i>
        Payments
    </a>

    <a href="expenses/view.php">
        <i class="fa-solid fa-receipt"></i>
        Expenses
    </a>

    <a href="logout.php" class="logout-btn">
        <i class="fa-solid fa-right-from-bracket"></i>
        Logout
    </a>

</aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOP BAR -->
        <div class="topbar">

            <h1>Dashboard</h1>

            <div class="user-info">
                Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>
            </div>

        </div>


        <!-- WELCOME BANNER -->
        <div class="welcome">

            <h2>Welcome to TailorPro!</h2>

            <p>Manage your tailoring business efficiently from one place.</p>

        </div>


        <!-- BUSINESS STATISTICS -->
        <h2>Business Overview</h2>

        <br>

        <div class="stats-grid">

           <div class="stat-card">
               <div class="card-icon">
               <i class="fa-solid fa-users"></i>
         </div>

    <h3>Total Customers</h3>
    <p><?php echo $customers; ?></p>
</div>

            <div class="stat-card">
    <div class="card-icon">
        <i class="fa-solid fa-ruler"></i>
    </div>
    <h3>Total Measurements</h3>
    <p><?php echo $measurements; ?></p>
</div>

            <div class="stat-card">
    <div class="card-icon">
        <i class="fa-solid fa-scissors"></i>
    </div>
    <h3>Total Orders</h3>
    <p><?php echo $orders; ?></p>
</div>

          <div class="stat-card">
    <div class="card-icon">
        <i class="fa-solid fa-clock"></i>
    </div>
    <h3>Pending Orders</h3>
    <p><?php echo $pending; ?></p>
</div>

            <div class="stat-card">
    <div class="card-icon">
        <i class="fa-solid fa-spinner"></i>
    </div>
    <h3>Orders In Progress</h3>
    <p><?php echo $in_progress; ?></p>
</div>
           <div class="stat-card">
    <div class="card-icon">
        <i class="fa-solid fa-circle-check"></i>
    </div>
    <h3>Completed Orders</h3>
    <p><?php echo $completed; ?></p>
</div>
            <div class="stat-card">
    <div class="card-icon">
        <i class="fa-solid fa-truck"></i>
    </div>
    <h3>Delivered Orders</h3>
    <p><?php echo $delivered; ?></p>
</div>
            <div class="stat-card">
    <div class="card-icon">
        <i class="fa-solid fa-money-bill-wave"></i>
    </div>
    <h3>Payments Received</h3>
    <p>KSh <?php echo number_format($payments, 2); ?></p>
</div>

            <div class="stat-card">
    <div class="card-icon">
        <i class="fa-solid fa-wallet"></i>
    </div>
    <h3>Outstanding Balance</h3>
    <p>KSh <?php echo number_format($balance, 2); ?></p>
</div>

            <div class="stat-card">
    <div class="card-icon">
        <i class="fa-solid fa-receipt"></i>
    </div>
    <h3>Total Expenses</h3>
    <p>KSh <?php echo number_format($expenses, 2); ?></p>
</div>
            <div class="stat-card">
    <div class="card-icon">
        <i class="fa-solid fa-chart-line"></i>
    </div>
    <h3>Business Profit</h3>
    <p>KSh <?php echo number_format($profit, 2); ?></p>
</div>

        </div>


        <!-- RECENT ORDERS -->
        <div class="section">

            <h2>Recent Orders</h2>

            <table>

                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Item</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>

                <?php if (mysqli_num_rows($recent_orders) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($recent_orders)) { ?>

                        <tr>
                            <td><?php echo $row['order_id']; ?></td>

                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>

                            <td><?php echo htmlspecialchars($row['item_description']); ?></td>

                            <td>KSh <?php echo number_format($row['total_amount'], 2); ?></td>

                            <td>
    <span class="status-badge <?php echo strtolower(str_replace(' ', '-', $row['status'])); ?>">
        <?php echo htmlspecialchars($row['status']); ?>
    </span>
</td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="5">No orders recorded yet.</td>
                    </tr>

                <?php } ?>

            </table>

        </div>

    </main>

</div>

</body>
</html>