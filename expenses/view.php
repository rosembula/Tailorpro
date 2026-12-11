```php
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

$sql = "SELECT * FROM expenses ORDER BY expense_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Expenses - TailorPro</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .page-container {
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h2 {
            color: #29243d;
        }

        .add-btn {
            background: #6c4ab6;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 6px;
        }

        .expense-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .expense-table th,
        .expense-table td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .expense-table th {
            background: #29243d;
            color: white;
        }

        .expense-table tr:hover {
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
            margin-top: 25px;
            color: #6c4ab6;
            text-decoration: none;
            font-weight: bold;
        }

        .table-container {
            overflow-x: auto;
        }
    </style>
</head>

<body>

<div class="page-container">

    <div class="page-header">
        <h2>Business Expenses</h2>

        <a href="add.php" class="add-btn">
            + Record New Expense
        </a>
    </div>

    <div class="table-container">

        <table class="expense-table">

            <tr>
                <th>ID</th>
                <th>Expense Name</th>
                <th>Description</th>
                <th>Amount (KSh)</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['expense_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['expense_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                        </td>

                        <td>
                            KSh <?php echo number_format($row['amount'], 2); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['expense_date']); ?>
                        </td>

                        <td>
                            <a class="edit-btn"
                               href="edit.php?id=<?php echo $row['expense_id']; ?>">
                                Edit
                            </a>

                            |

                            <a class="delete-btn"
                               href="delete.php?id=<?php echo $row['expense_id']; ?>"
                               onclick="return confirm('Are you sure you want to delete this expense?')">
                                Delete
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6" style="text-align:center;">
                        No expenses recorded yet.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <a href="../index.php" class="back-btn">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
```