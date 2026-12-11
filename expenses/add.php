```php
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

$error = "";

if (isset($_POST['save'])) {

    $expense_name = trim($_POST['expense_name']);
    $description = trim($_POST['description']);
    $amount = $_POST['amount'];
    $expense_date = $_POST['expense_date'];

    $sql = "INSERT INTO expenses
            (expense_name, description, amount, expense_date)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "ssds",
            $expense_name,
            $description,
            $amount,
            $expense_date
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: view.php");
            exit();
        } else {
            $error = "Error saving expense: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);

    } else {
        $error = "Database error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Expense - TailorPro</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .form-container {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .form-container h2 {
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
            color: #333;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
        }

        .form-group textarea {
            height: 100px;
            resize: vertical;
        }

        .save-btn {
            background: #6c4ab6;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        .save-btn:hover {
            background: #543593;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            color: #6c4ab6;
            text-decoration: none;
            font-weight: bold;
        }

        .error-message {
            color: #dc3545;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="form-container">

    <h2>Record a New Expense</h2>

    <?php if (!empty($error)) { ?>
        <p class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <div class="form-group">
            <label>Expense Name:</label>
            <input type="text" name="expense_name" required>
        </div>

        <div class="form-group">
            <label>Description:</label>
            <textarea name="description"></textarea>
        </div>

        <div class="form-group">
            <label>Amount (KSh):</label>
            <input type="number" name="amount" step="0.01" min="0.01" required>
        </div>

        <div class="form-group">
            <label>Expense Date:</label>
            <input type="date" name="expense_date" required>
        </div>

        <button type="submit" name="save" class="save-btn">
            Save Expense
        </button>

    </form>

    <a href="view.php" class="back-btn">
        ← Back to Expenses
    </a>

</div>

</body>
</html>
```