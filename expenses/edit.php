```php
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid expense ID.");
}

$id = (int) $_GET['id'];
$error = "";

$sql = "SELECT * FROM expenses WHERE expense_id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$expense = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$expense) {
    die("Expense not found.");
}

if (isset($_POST['update'])) {

    $expense_name = trim($_POST['expense_name']);
    $description = trim($_POST['description']);
    $amount = $_POST['amount'];
    $expense_date = $_POST['expense_date'];

    $sql = "UPDATE expenses
            SET expense_name = ?, description = ?, amount = ?, expense_date = ?
            WHERE expense_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "ssdsi",
            $expense_name,
            $description,
            $amount,
            $expense_date,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: view.php");
            exit();
        } else {
            $error = "Error updating expense: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);

    } else {
        $error = "Database error: " . mysqli_error($conn);
    }

    // Keep the submitted values in the form if an error occurs.
    $expense['expense_name'] = $expense_name;
    $expense['description'] = $description;
    $expense['amount'] = $amount;
    $expense['expense_date'] = $expense_date;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense - TailorPro</title>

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

        .update-btn {
            background: #6c4ab6;
            color: white;
            border: none;
            padding