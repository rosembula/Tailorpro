<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

$sql = "SELECT * FROM customers ORDER BY customer_id ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Customers | TailorPro</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .customers-page {
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-header h1 {
            color: #29243d;
            margin: 0;
        }

        .add-customer-btn {
            background: #6c4ab6;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 6px;
        }

        .add-customer-btn:hover {
            background: #51348f;
        }

        .customer-table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .customer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .customer-table th {
            background: #29243d;
            color: white;
            padding: 14px;
            text-align: left;
        }

        .customer-table td {
            padding: 13px;
            border-bottom: 1px solid #eee;
        }

        .customer-table tr:hover {
            background: #f8f5ff;
        }

        .action-link {
            text-decoration: none;
            margin-right: 10px;
            font-weight: bold;
        }

        .edit-link {
            color: #6c4ab6;
        }

        .delete-link {
            color: #dc3545;
        }

        .empty-message {
            text-align: center;
            padding: 25px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="customers-page">

    <div class="page-header">
        <h1><i class="fas fa-users"></i> Registered Customers</h1>

        <a href="add.php" class="add-customer-btn">
            <i class="fas fa-plus"></i> Add New Customer
        </a>
    </div>

    <div class="customer-table-container">

        <table class="customer-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Date Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php
                if ($result && mysqli_num_rows($result) > 0) {

                    while ($row = mysqli_fetch_assoc($result)) {
                ?>

                <tr>
                    <td><?php echo htmlspecialchars($row['customer_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['address'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>

                    <td>
                        <a class="action-link edit-link"
                           href="edit.php?id=<?php echo $row['customer_id']; ?>">
                            <i class="fas fa-edit"></i> Edit
                        </a>

                        <a class="action-link delete-link"
                           href="delete.php?id=<?php echo $row['customer_id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this customer?');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>

                <?php
                    }

                } else {
                    echo "<tr><td colspan='7' class='empty-message'>No customers registered yet.</td></tr>";
                }
                ?>

            </tbody>

        </table>

    </div>

    <br>

    <a href="../index.php">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>

</div>

</body>
</html>