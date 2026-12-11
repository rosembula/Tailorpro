<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $sql = "INSERT INTO customers (full_name, phone, email, address)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, "ssss", $full_name, $phone, $email, $address);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Customer registered successfully!";
        } else {
            $message = "Error registering customer: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Database error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Customer | TailorPro</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        .customers-page {
            padding: 30px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #29243d;
        }

        .customer-form-container {
            background: white;
            max-width: 650px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #29243d;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #6c4ab6;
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
            background: #51348f;
        }

        .message {
            padding: 12px;
            background: #e8f5e9;
            color: #256029;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #6c4ab6;
            text-decoration: none;
        }

    </style>

</head>

<body>

<div class="customers-page">

    <div class="page-header">
        <h1><i class="fas fa-user-plus"></i> Register New Customer</h1>
        <p>Add a new customer to your TailorPro system.</p>
    </div>

    <div class="customer-form-container">

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" placeholder="Enter customer's full name" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="Enter phone number" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter email address">
            </div>

            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" placeholder="Enter customer's address">
            </div>

            <button type="submit" class="save-btn">
                <i class="fas fa-save"></i> Save Customer
            </button>

        </form>

        <a href="view.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Customers
        </a>

    </div>

</div>

</body>
</html>