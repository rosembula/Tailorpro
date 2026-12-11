<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

$sql = "SELECT measurements.*, customers.full_name
        FROM measurements
        JOIN customers ON measurements.customer_id = customers.customer_id
        ORDER BY measurement_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Measurements | TailorPro</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        .measurements-page {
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
        }

        .add-btn {
            background: #6c4ab6;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 6px;
        }

        .add-btn:hover {
            background: #51348f;
        }

        .measurement-table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .measurement-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1300px;
        }

        .measurement-table th {
            background: #29243d;
            color: white;
            padding: 14px;
            text-align: left;
            white-space: nowrap;
        }

        .measurement-table td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            white-space: nowrap;
        }

        .measurement-table tr:hover {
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

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #6c4ab6;
            text-decoration: none;
        }

    </style>

</head>

<body>

<div class="measurements-page">

    <div class="page-header">

        <h1>
            <i class="fas fa-ruler-combined"></i> Customer Measurements
        </h1>

        <a href="add.php" class="add-btn">
            <i class="fas fa-plus"></i> Add Measurements
        </a>

    </div>

    <div class="measurement-table-container">

        <table class="measurement-table">

            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Shoulder</th>
                    <th>Bust</th>
                    <th>Waist</th>
                    <th>Waist Length</th>
                    <th>Hips</th>
                    <th>Sleeve</th>
                    <th>Sleeve Round</th>
                    <th>Dress Length</th>
                    <th>Neck</th>
                    <th>Trouser Length</th>
                    <th>Trouser Bottoms</th>
                    <th>Trouser Seat</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['shoulder']); ?></td>
                        <td><?php echo htmlspecialchars($row['bust']); ?></td>
                        <td><?php echo htmlspecialchars($row['waist']); ?></td>
                        <td><?php echo htmlspecialchars($row['waist_length']); ?></td>
                        <td><?php echo htmlspecialchars($row['hips']); ?></td>
                        <td><?php echo htmlspecialchars($row['sleeve_length']); ?></td>
                        <td><?php echo htmlspecialchars($row['sleeve_round']); ?></td>
                        <td><?php echo htmlspecialchars($row['dress_length']); ?></td>
                        <td><?php echo htmlspecialchars($row['neck']); ?></td>
                        <td><?php echo htmlspecialchars($row['trouser_length']); ?></td>
                        <td><?php echo htmlspecialchars($row['trouser_bottoms']); ?></td>
                        <td><?php echo htmlspecialchars($row['trouser_seat']); ?></td>
                        <td><?php echo htmlspecialchars($row['measurement_date']); ?></td>

                        <td>
                            <a class="action-link edit-link"
                               href="edit.php?id=<?php echo $row['measurement_id']; ?>">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <a class="action-link delete-link"
                               href="delete.php?id=<?php echo $row['measurement_id']; ?>"
                               onclick="return confirm('Delete these measurements?')">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>

                    </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="15" class="empty-message">
                            No measurements registered yet.
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

    <a href="../index.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>

</div