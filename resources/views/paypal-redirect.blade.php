<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التوجه إلى PayPal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            text-align: center;
            padding: 50px;
            background: #f8f9fa;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 500px;
            margin: 0 auto;
        }
        .paypal-logo {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .loading {
            border: 5px solid #f3f3f3;
            border-top: 5px solid #0070ba;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 2s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="paypal-logo">📧</div>
        <h2>جاري التوجه إلى PayPal...</h2>
        <p>سيتم نقل تلقائي لصفحة الدفع خلال 3 ثواني</p>

        <div class="loading"></div>

        <div style="margin-top: 20px;">
            <p><strong>المبلغ:</strong> ${{ number_format($amount, 2) }}</p>
            <p><strong>البريد:</strong> {{ $customer_email }}</p>
            <p><strong>رقم العملية:</strong> {{ $payment->payment_gateway_id }}</p>
        </div>

        <div style="margin-top: 30px;">
            <button onclick="completePayment()" style="
                background: #0070ba;
                color: white;
                border: none;
                padding: 12px 30px;
                border-radius: 5px;
                cursor: pointer;
                font-size: 16px;
            ">محاكاة اكتمال الدفع</button>

            <br><br>

            <button onclick="cancelPayment()" style="
                background: #6c757d;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 5px;
                cursor: pointer;
            ">إلغاء العملية</button>
        </div>
    </div>

    <script>
        function completePayment() {
            // محاكاة اكتمال الدفع
            fetch('/paypal/success?paymentId={{ $payment->payment_gateway_id }}')
                .then(() => {
                    window.location.href = '/?success=تم الدفع عبر PayPal بنجاح!';
                });
        }

        function cancelPayment() {
            window.location.href = '/?error=تم إلغاء عملية الدفع';
        }

        setTimeout(() => {
            document.querySelector('button').click();
        }, 5000);
    </script>
</body>
</html>
