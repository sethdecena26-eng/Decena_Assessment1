 <?php
include "../db.php";
 
 
$booking_id = $_GET['booking_id'];
 
 
$booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bookings WHERE booking_id=$booking_id"));
 
 
$paidRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount_paid),0) AS paid FROM payments WHERE booking_id=$booking_id"));
$total_paid = $paidRow['paid'];
 
 
$balance = $booking['total_cost'] - $total_paid;
$message = "";
 
 
if (isset($_POST['pay'])) {
  $amount = $_POST['amount_paid'];
  $method = $_POST['method'];
 
 
  if ($amount <= 0) {
    $message = "Invalid amount!";
  } else if ($amount > $balance) {
    $message = "Amount exceeds balance!";
  } else {
 
 
    // 1) Insert payment
    mysqli_query($conn, "INSERT INTO payments (booking_id, amount_paid, method)
      VALUES ($booking_id, $amount, '$method')");
 
 
    // 2) Recompute total paid (after insert)
    $paidRow2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount_paid),0) AS paid FROM payments WHERE booking_id=$booking_id"));
    $total_paid2 = $paidRow2['paid'];
 
 
    // 3) Recompute new balance
    $new_balance = $booking['total_cost'] - $total_paid2;
 
 
    // 4) If fully paid, update booking status to PAID
    if ($new_balance <= 0.009) {
      mysqli_query($conn, "UPDATE bookings SET status='PAID' WHERE booking_id=$booking_id");
    }
 
 
    header("Location: bookings_list.php");
    exit;
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Process Payment</title>
<link rel="stylesheet" href="../style.css"></head>
<body>
 
 
<<?php include "../nav.php"; ?>

<div class="payment-wrapper">

  <div class="payment-card">

    <h2>Process Payment</h2>
    <p class="booking-ref">Booking #<?php echo $booking_id; ?></p>

    <div class="payment-summary">
      <div class="summary-box">
        <span>Total Cost</span>
        <h3>₱<?php echo number_format($booking['total_cost'],2); ?></h3>
      </div>

      <div class="summary-box">
        <span>Total Paid</span>
        <h3>₱<?php echo number_format($total_paid,2); ?></h3>
      </div>

      <div class="summary-box balance">
        <span>Balance</span>
        <h3>₱<?php echo number_format($balance,2); ?></h3>
      </div>
    </div>

    <p class="error-msg"><?php echo $message; ?></p>

    <form method="post" class="payment-form">

      <div class="form-group">
        <label>Amount Paid</label>
        <input type="number" name="amount_paid" step="0.01" required>
      </div>

      <div class="form-group">
        <label>Method</label>
        <select name="method">
          <option value="CASH">CASH</option>
          <option value="GCASH">GCASH</option>
          <option value="CARD">CARD</option>
        </select>
      </div>

      <button type="submit" name="pay" class="btn-pay">
        Save Payment
      </button>

    </form>

  </div>
</div>
</body>
</html>
 