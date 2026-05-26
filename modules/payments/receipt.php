<?php
require_once '../../config/config.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT p.*, f.flat_number, f.owner_name, f.mobile, b.name as building_name 
          FROM maintenance_payments p 
          JOIN flats f ON p.flat_id = f.id 
          LEFT JOIN buildings b ON f.building_id = b.id
          WHERE p.id = $id";
$result = $conn->query($query);
$payment = $result->fetch_assoc();

if (!$payment) {
    die("Receipt not found.");
}

$monthName = date("F", mktime(0, 0, 0, $payment['month'], 10));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - <?php echo $payment['receipt_no']; ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; line-height: 1.6; }
        .receipt-box { max-width: 800px; margin: 30px auto; padding: 40px; border: 2px solid #7c4a33; border-radius: 10px; background: #fff; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { color: #7c4a33; font-size: 28px; font-weight: bold; }
        .receipt-title { font-size: 24px; text-transform: uppercase; color: #7c4a33; margin-top: 10px; }
        .details-row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .label { font-weight: bold; color: #666; width: 150px; }
        .value { border-bottom: 1px dotted #ccc; flex-grow: 1; padding-left: 10px; }
        .amount-box { background: #fdfaf7; border: 1px solid #7c4a33; padding: 20px; margin-top: 30px; text-align: center; }
        .amount { font-size: 32px; font-weight: bold; color: #7c4a33; }
        .footer { margin-top: 50px; display: flex; justify-content: space-between; }
        .signature { border-top: 1px solid #333; width: 200px; text-align: center; padding-top: 10px; margin-top: 40px; }
        @media print {
            .no-print { display: none; }
            .receipt-box { border: 1px solid #ccc; margin: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="no-print" style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()" style="padding: 10px 20px; background: #7c4a33; color: #fff; border: none; border-radius: 5px; cursor: pointer;">Print Receipt</button>
</div>

<div class="receipt-box">
    <div class="header">
        <div>
            <div class="logo"><?php echo APP_NAME; ?></div>
            <p>Maintenance Fund Payment Receipt</p>
        </div>
        <div style="text-align: right;">
            <div class="receipt-title">RECEIPT</div>
            <p><strong>No:</strong> <?php echo $payment['receipt_no']; ?><br>
            <strong>Date:</strong> <?php echo date('d-m-Y', strtotime($payment['payment_date'])); ?></p>
        </div>
    </div>

    <div class="details">
        <div class="details-row">
            <span class="label">Received From:</span>
            <span class="value"><?php echo $payment['owner_name']; ?></span>
        </div>
        <div class="details-row">
            <span class="label">Flat Number:</span>
            <span class="value"><?php echo $payment['flat_number']; ?> (<?php echo $payment['building_name']; ?>)</span>
        </div>
        <div class="details-row">
            <span class="label">For the Period:</span>
            <span class="value"><?php echo $monthName . ' ' . $payment['year']; ?></span>
        </div>
        <div class="details-row">
            <span class="label">Payment Mode:</span>
            <span class="value"><?php echo $payment['payment_mode']; ?></span>
        </div>
        <?php if($payment['remarks']): ?>
        <div class="details-row">
            <span class="label">Remarks:</span>
            <span class="value"><?php echo $payment['remarks']; ?></span>
        </div>
        <?php endif; ?>
    </div>

    <div class="amount-box">
        <div style="font-size: 14px; color: #666; margin-bottom: 5px;">Total Amount Received</div>
        <div class="amount"><?php echo formatCurrency($payment['amount_paid']); ?></div>
    </div>

    <div class="footer">
        <div>
            <p class="small" style="font-size: 12px; color: #999;">This is a computer generated receipt.</p>
        </div>
        <div class="signature">
            Authorized Signatory
        </div>
    </div>
</div>

</body>
</html>
