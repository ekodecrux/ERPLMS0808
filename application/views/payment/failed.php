<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Status</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style type="text/css">
    body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  background-color: #f0f0f0;
}

.payment-failed {
  text-align: center;
  background-color: #fff;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.payment-failed h2 {
  color: #FF5722;
}

.payment-failed p {
  margin-bottom: 10px;
}

  </style>
</head>
<body>
  <div class="payment-failed">
    <img src="failed.png">
    <h2>Payment Failed</h2>
    <p>There was an issue processing your payment.</p>
    <p>Please try again or contact support.</p>
  </div>
</body>
</html>
