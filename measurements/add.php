<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = $_POST['customer_id'];
    $shoulder = $_POST['shoulder'];
    $bust = $_POST['bust'];
    $waist = $_POST['waist'];
    $waist_length = $_POST['waist_length'];
    $hips = $_POST['hips'];
    $sleeve_length = $_POST['sleeve_length'];
    $sleeve_round = $_POST['sleeve_round'];
    $dress_length = $_POST['dress_length'];
    $neck = $_POST['neck'];
    $trouser_length = $_POST['trouser_length'];
    $trouser_bottoms = $_POST['trouser_bottoms'];
    $trouser_seat = $_POST['trouser_seat'];

    $sql = "INSERT INTO measurements
    (customer_id, shoulder, bust, waist, hips, sleeve_length,
    dress_length, neck, trouser_length, waist_length, sleeve_round,
    trouser_bottoms, trouser_seat)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "idddddddddddd",
            $customer_id,
            $shoulder,
            $bust,
            $waist,
            $hips,
            $sleeve_length,
            $dress_length,
            $neck,
            $trouser_length,
            $waist_length,
            $sleeve_round,
            $trouser_bottoms,
            $trouser_seat
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Measurements saved successfully!";
        } else {
            $message = "Error saving measurements: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Database error: " . mysqli_error($conn);
    }
}

$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY full_name ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Measurements | TailorPro</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        .measurements-page {
            padding: 30px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #29243d;
        }

        .measurement-form-container {
            background: white;
            max-width: 850px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 10px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #29243d;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #6c4ab6;
        }

        .section-title {
            color: #6c4ab6;
            margin: 25px 0 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .save-btn {
            background: #6c4ab6;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            margin-top: 20px;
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

        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

<div class="measurements-page">

    <div class="page-header">

        <h1>
            <i class="fas fa-ruler-combined"></i> Record Customer Measurements
        </h1>

        <p>Enter the customer's body measurements in centimetres.</p>

    </div>

    <div class="measurement-form-container">

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-group">

                <label>Select Customer</label>

                <select name="customer_id" required>

                    <option value="">Choose Customer</option>

                    <?php while ($customer = mysqli_fetch_assoc($customers)) { ?>

                        <option value="<?php echo $customer['customer_id']; ?>">
                            <?php echo htmlspecialchars($customer['full_name']); ?>
                        </option>

                    <?php } ?>

                </select>

            </div>

            <h3 class="section-title">Upper Body Measurements</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Shoulder (cm)</label>
                    <input type="number" step="0.01" name="shoulder" required>
                </div>

                <div class="form-group">
                    <label>Bust (cm)</label>
                    <input type="number" step="0.01" name="bust" required>
                </div>

                <div class="form-group">
                    <label>Waist (cm)</label>
                    <input type="number" step="0.01" name="waist" required>
                </div>

                <div class="form-group">
                    <label>Waist Length (cm)</label>
                    <input type="number" step="0.01" name="waist_length" required>
                </div>

                <div class="form-group">
                    <label>Hips (cm)</label>
                    <input type="number" step="0.01" name="hips" required>
                </div>

                <div class="form-group">
                    <label>Sleeve Length (cm)</label>
                    <input type="number" step="0.01" name="sleeve_length" required>
                </div>

                <div class="form-group">
                    <label>Sleeve Round (cm)</label>
                    <input type="number" step="0.01" name="sleeve_round" required>
                </div>

                <div class="form-group">
                    <label>Neck (cm)</label>
                    <input type="number" step="0.01" name="neck" required>
                </div>

            </div>

            <h3 class="section-title">Dress Measurements</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Dress Length (cm)</label>
                    <input type="number" step="0.01" name="dress_length" required>
                </div>

            </div>

            <h3 class="section-title">Trouser Measurements</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Trouser Length (cm)</label>
                    <input type="number" step="0.01" name="trouser_length" required>
                </div>

                <div class="form-group">
                    <label>Trouser Seat (cm)</label>
                    <input type="number" step="0.01" name="trouser_seat" required>
                </div>

                <div class="form-group">
                    <label>Trouser Bottoms (cm)</label>
                    <input type="number" step="0.01" name="trouser_bottoms" required>
                </div>

            </div>

            <button type="submit" class="save-btn">
                <i class="fas fa-save"></i> Save Measurements
            </button>

        </form>

        <a href="view.php" class="back-link">
            <i class="fas fa-arrow-left"></i> View Measurements
        </a>

    </div>

</div>

</body>
</html>