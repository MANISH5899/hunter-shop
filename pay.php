<?php
session_start();
include "./db.php";

// Ensure user and order exist
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$uid = $_SESSION['user_id'];

// Assuming you’ve placed the order and have $order_id & $total
$order_id = $_SESSION['last_order_id'];
$total    = $_SESSION['last_order_total'];  // in rupees

// You will create Razorpay order via server below
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Pay Now - Foodie Hunter</title>
  <link rel="stylesheet" href="payment.css">
</head>
<body>
<div class="payment-container">
  <h2>Complete Payment</h2>
  <p>Order #<?= htmlspecialchars($order_id) ?></p>
  <p>Total Amount: <strong>₹<?= htmlspecialchars($total) ?></strong></p>

  <button id="rzp-button" class="btn-pay">Pay Now</button>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
// On click, call server to create Razorpay order and open checkout
document.getElementById('rzp-button').onclick = function (e) {
    e.preventDefault();
    fetch('php/create_razorpay_order.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({order_id: <?= json_encode($order_id) ?>, amount: <?= json_encode($total) ?>})
    }).then(function(res){ return res.json(); })
      .then(function(data){
        if (data.error) {
          alert(data.error);
          return;
        }
        var options = {
          "key": data.key,
          "amount": data.amount,  // in paise
          "currency": data.currency,
          "name": "Foodie Hunter",
          "description": "Order #"+<?= json_encode($order_id) ?>,
          "order_id": data.id,
          "handler": function (response){
             // send payment details for verification
             fetch('php/verify_payment.php', {
               method: 'POST',
               headers: {'Content-Type': 'application/json'},
               body: JSON.stringify(response)
             }).then(function(res){ return res.text(); })
               .then(function(txt){ alert(txt); window.location='orders.php'; });
          },
          "prefill": {
            "email": "<?= htmlspecialchars($user['email'] ?? '') ?>"
          },
          "theme": {
            "color": "#007bff"
          }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
    }).catch(function(error){
        console.error(error);
        alert("Payment failed. Try again.");
    });
}
</script>
</body>
</html>
