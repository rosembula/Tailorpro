<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/databaseconnection.php';

if (!isset($_GET['id'])) {
    die("Measurement ID missing.");
}

$id = (int) $_GET['id'];

if ($id <= 0) {
    die("Invalid measurement ID.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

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
    $trouser_seat = $_POST['trouser_seat'];
    $trouser_bottoms = $_POST['trouser_bottoms'];

    $sql = "UPDATE measurements SET
            shoulder=?, bust=?, waist=?, hips=?,
            sleeve_length=?, dress_length=?, neck=?, trouser_length=?,
            waist_length=?, sleeve_round=?, trouser_seat=?, trouser_bottoms=?
            WHERE measurement_id=?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Database error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ddddddddddddi",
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
        $trouser_seat,
        $trouser_bottoms,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: view.php");
        exit;
    } else {
        echo "Error updating measurements: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

$sql = "SELECT * FROM measurements WHERE measurement_id=?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$measurement = mysqli_fetch_assoc($result);

if (!$measurement) {
    die("Measurement not found.");
}

$fields = [
    'shoulder' => 'Shoulder',
    'bust' => 'Bust',
    'waist' => 'Waist',
    'waist_length' => 'Waist Length',
    'hips' => 'Hips',
    'sleeve_length' => 'Sleeve Length',
    'sleeve_round' => 'Sleeve Round',
    'dress_length' => 'Dress Length',
    'neck' => 'Neck',
    'trouser_length' => 'Trouser Length',
    'trouser_seat' => 'Trouser Seat',
    'trouser_bottoms' => 'Trouser Bottoms'
];
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Measurements | TailorPro</title>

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
            padding: 30px