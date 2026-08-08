<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status</title>
    <style>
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

        .payment-status {
            text-align: center;
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 80%;
        }

        .payment-status h2 {
            margin-top: 0;
        }

        .success-message {
            color: #4CAF50;
        }

        .error-message {
            color: #FF5722;
        }

        .payment-status p {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="payment-status">
        <?php
        // Check status here and set appropriate message and class dynamically
        $payment_status = 'success'; // Replace with your logic to determine status ('success' or 'failed')
        if ($payment_status === 'success') {
            $message = 'Payment Successful!';
            $message_class = 'success-message';
        } else {
            $message = 'Payment Failed!';
            $message_class = 'error-message';
        }
        ?>

        <h2 class="<?php echo $message_class; ?>"><?php echo $message; ?></h2>

        <?php if ($payment_status === 'success') { ?>
            <p>Your payment has been processed successfully.</p>
            <p>Thank you for your purchase!</p>
        <?php } else { ?>
            <p>There was an issue processing your payment.</p>
            <p>Please try again or contact support.</p>
        <?php } ?>
    </div>
</body>
</html>
