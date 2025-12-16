<?php
include('../config.php');

$eid = $_GET['eid'] ?? null;

if (!$eid) {
    die('Event ID not provided.');
}

$payment_query = mysqli_query($conn, "SELECT * FROM `catigories_description` WHERE `categories_id`='$eid'");

$payment_data = mysqli_fetch_assoc($payment_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
</head>
<body>
    <div>
        <center>
            <h2>
                <?= htmlspecialchars($payment_data['categories_name'] ?? 'Class Name Not Found'); ?>
            </h2>
            <?php if (!empty($payment_data['payment_qr'])): ?>
                <img src="../admin/payment_qr/<?= htmlspecialchars($payment_data['payment_qr']); ?>" alt="QR Code" style="height:600px;width:auto;">
            <?php else: ?>
                <p><b>QR Code Not Found</b></p>
            <?php endif; ?>
            <p><b><a href="tel:9238811116;">Contact Administrator on 9238811116</a></b></p>
            <p><a href="dashboard.php">Back to Dashboard</a></p>
        </center>
    </div>
</body>
</html>
