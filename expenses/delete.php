```php
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid expense ID.");
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM expenses WHERE expense_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        header("Location: view.php");
        exit();
    } else {
        echo "Expense not found.";
    }

} else {
    echo "Error deleting expense: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
?>
```