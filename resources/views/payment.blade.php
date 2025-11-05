<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة الدفع المتكاملة</title>
    <script src="https://js.stripe.com/v3/"></script>
    <!-- PayPal SDK -->
    <script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_CLIENT_ID', 'sb') }}&currency=USD"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            direction: rtl;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: #2c3e50;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin-bottom: 10px;
            font-size: 2rem;
        }
        .content {
            padding: 30px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #3498db;
        }
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .payment-method {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .payment-method:hover {
            border-color: #3498db;
        }
        .payment-method.selected {
            border-color: #2ecc71;
            background: #f8fff9;
        }
        .method-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .method-name {
            font-weight: 600;
            color: #2c3e50;
        }
        .stripe-section {
            display: none;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            border: 2px solid #e0e0e0;
        }
        .paypal-section {
            display: none;
            text-align: center;
            margin: 20px 0;
        }
        .test-cards {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            font-size: 14px;
        }
        .test-cards h4 {
            color: #856404;
            margin-bottom: 10px;
        }
        .btn {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #27ae60;
        }
        .btn:disabled {
            background: #95a5a6;
            cursor: not-allowed;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-info {
            background: #cce7ff;
            color: #004085;
            border: 1px solid #b3d7ff;
        }
        .nav-links {
            text-align: center;
            margin-top: 20px;
        }
        .nav-links a {
            color: #3498db;
            text-decoration: none;
            margin: 0 10px;
            padding: 10px 20px;
            border: 2px solid #3498db;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .nav-links a:hover {
            background: #3498db;
            color: white;
        }
        #card-element {
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            background: white;
        }
        .bank-details, .cash-details {
            display: none;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            border: 2px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌐 بوابة الدفع المتكاملة</h1>
            <p>اختر طريقة الدفع المناسبة وأكمل العملية</p>
        </div>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">{!! session('info') !!}</div>
            @endif

            <form action="{{ route('pay') }}" method="POST" id="payment-form">
                @csrf

                <div class="form-group">
                    <label for="customer_name">الاسم الكامل:</label>
                    <input type="text" name="customer_name" id="customer_name" required value="{{ old('customer_name') }}">
                </div>

                <div class="form-group">
                    <label for="customer_email">البريد الإلكتروني:</label>
                    <input type="email" name="customer_email" id="customer_email" required value="{{ old('customer_email') }}">
                </div>

                <div class="form-group">
                    <label for="amount">المبلغ ($):</label>
                    <input type="number" name="amount" id="amount" min="1" step="0.01" required value="{{ old('amount') }}">
                </div>

                <div class="form-group">
                    <label>طريقة الدفع:</label>
                    <div class="payment-methods">
                        <div class="payment-method" data-method="stripe">
                            <div class="method-icon">💳</div>
                            <div class="method-name">بطاقة ائتمان</div>
                        </div>
                        <div class="payment-method" data-method="paypal">
                            <div class="method-icon">📧</div>
                            <div class="method-name">PayPal</div>
                        </div>
                        <div class="payment-method" data-method="bank_transfer">
                            <div class="method-icon">🏦</div>
                            <div class="method-name">تحويل بنكي</div>
                        </div>
                        <div class="payment-method" data-method="cash">
                            <div class="method-icon">💵</div>
                            <div class="method-name">دفع نقدي</div>
                        </div>
                    </div>
                    <input type="hidden" name="payment_method" id="payment_method" required>
                </div>

                <!-- قسم Stripe للبطاقات -->
                <div class="stripe-section" id="stripe-section">
                    <div class="test-cards">
                        <h4>💳 بطاقات اختبار Stripe:</h4>
                        <div><strong>بطاقة ناجحة:</strong> 4242 4242 4242 4242</div>
                        <div><strong>تاريخ انتهاء:</strong> أي تاريخ مستقبلي</div>
                        <div><strong>CVV:</strong> أي 3 أرقام</div>
                        <div><strong>الرمز البريدي:</strong> أي 5 أرقام</div>
                    </div>

                    <div class="form-group">
                        <label for="card-element">بيانات البطاقة:</label>
                        <div id="card-element"></div>
                    </div>
                    <input type="hidden" name="stripeToken" id="stripeToken">
                </div>

                <!-- قسم PayPal -->
                <div class="paypal-section" id="paypal-section">
                    <div class="test-cards">
                        <h4>🔐 اختبار PayPal:</h4>
                        <div><strong>بريد اختبار:</strong> sb-4f8jv25173625@personal.example.com</div>
                        <div><strong>كلمة سر:</strong> +U%7W?P%q6</div>
                    </div>
                    <div id="paypal-button-container"></div>
                </div>

                <!-- قسم التحويل البنكي -->
                <div class="bank-details" id="bank-details">
                    <div class="test-cards">
                        <h4>🏦 تفاصيل التحويل البنكي:</h4>
                        <div><strong>اسم البنك:</strong> البنك الأهلي</div>
                        <div><strong>رقم الحساب:</strong> SA08 8000 1234 5678 9012 3456</div>
                        <div><strong>اسم الحساب:</strong> شركة الدفع المتكاملة</div>
                        <div><strong>IBAN:</strong> SA03 8000 0001 2345 6789 1234</div>
                        <div><strong>SWIFT Code:</strong> NCBKSARI</div>
                    </div>
                </div>

                <!-- قسم الدفع النقدي -->
                <div class="cash-details" id="cash-details">
                    <div class="test-cards">
                        <h4>💵 أماكن الدفع النقدي:</h4>
                        <div><strong>فرع الرئيسي:</strong> شارع الملك فهد، الرياض</div>
                        <div><strong>فرع النخيل:</strong> حي النخيل، جدة</div>
                        <div><strong>فرع الخليج:</strong> شارع الخليج، الدمام</div>
                    </div>
                </div>

                <button type="submit" class="btn" id="submit-btn">
                    اتمام عملية الدفع
                </button>
            </form>

            <div class="nav-links">
                <a href="{{ route('payments.list') }}">عرض جميع المدفوعات</a>
            </div>
        </div>
    </div>

    <script>
        // تهيئة Stripe
        var stripe = Stripe('{{ env("STRIPE_KEY") }}');
        var elements = stripe.elements();
        var cardElement = elements.create('card', {
            style: {
                base: {
                    fontSize: '16px',
                    color: '#424770',
                    '::placeholder': {
                        color: '#aab7c4',
                    },
                    padding: '10px 12px',
                },
            }
        });

        // PayPal Button Integration
        function initPayPalButton() {
            // إذا لم يكن SDK موجود، نستخدم المحاكاة
            if (typeof paypal === 'undefined') {
                document.getElementById('paypal-button-container').innerHTML = `
                    <button type="button" onclick="simulatePayPalPayment()" style="
                        background: #0070ba;
                        color: white;
                        border: none;
                        padding: 15px 40px;
                        border-radius: 5px;
                        cursor: pointer;
                        font-size: 16px;
                        font-weight: bold;
                        margin: 10px;
                    ">
                        🎯 محاكاة دفع PayPal
                    </button>
                    <button type="button" onclick="showManualPayPal()" style="
                        background: #ffc439;
                        color: #000;
                        border: none;
                        padding: 15px 30px;
                        border-radius: 5px;
                        cursor: pointer;
                        font-size: 14px;
                        margin: 10px;
                    ">
                        📧 إدخال يدوي لبيانات PayPal
                    </button>
                `;
                return;
            }

            // تكامل PayPal الفعلي
            paypal.Buttons({
                style: {
                    layout: 'vertical',
                    color: 'blue',
                    shape: 'rect',
                    label: 'paypal',
                    height: 45
                },

                createOrder: function(data, actions) {
                    const amount = document.getElementById('amount').value;
                    const email = document.getElementById('customer_email').value;
                    const name = document.getElementById('customer_name').value;

                    if (!amount || amount < 1) {
                        alert('يرجى إدخال مبلغ صحيح');
                        return;
                    }

                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: amount,
                                currency_code: 'USD'
                            },
                            description: 'Payment for ' + name,
                            custom_id: email
                        }]
                    });
                },

                onApprove: function(data, actions) {
                    // إظهار تحميل
                    const submitBtn = document.getElementById('submit-btn');
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'جاري تأكيد الدفع...';

                    return actions.order.capture().then(function(details) {
                        // إرسال البيانات للسيرفر
                        const formData = new FormData();
                        formData.append('_token', document.querySelector('input[name="_token"]').value);
                        formData.append('amount', document.getElementById('amount').value);
                        formData.append('payment_method', 'paypal');
                        formData.append('customer_email', document.getElementById('customer_email').value);
                        formData.append('customer_name', document.getElementById('customer_name').value);
                        formData.append('paypal_order_id', data.orderID);

                        fetch('/paypal/js-handler', {
                            method: 'POST',
                            body: formData
                        }).then(response => response.json())
                          .then(data => {
                            if (data.success) {
                                window.location.href = '/?success=' + encodeURIComponent(data.message);
                            } else {
                                alert('حدث خطأ: ' + data.message);
                                submitBtn.disabled = false;
                                submitBtn.textContent = 'إتمام عملية الدفع';
                            }
                        });
                    });
                },

                onError: function(err) {
                    console.error('PayPal Error:', err);
                    alert('حدث خطأ في عملية PayPal: ' + err.message);
                },

                onCancel: function(data) {
                    console.log('Payment cancelled:', data);
                    alert('تم إلغاء عملية الدفع عبر PayPal');
                }

            }).render('#paypal-button-container');
        }

        // محاكاة دفع PayPal
        function simulatePayPalPayment() {
            const amount = document.getElementById('amount').value;
            const email = document.getElementById('customer_email').value;
            const name = document.getElementById('customer_name').value;

            if (!amount || amount < 1) {
                alert('يرجى إدخال مبلغ صحيح');
                return;
            }

            if (!email || !name) {
                alert('يرجى ملء جميع الحقول');
                return;
            }

            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'جاري محاكاة الدفع...';

            // محاكاة عملية الدفع
            setTimeout(() => {
                const formData = new FormData();
                formData.append('_token', document.querySelector('input[name="_token"]').value);
                formData.append('amount', amount);
                formData.append('payment_method', 'paypal');
                formData.append('customer_email', email);
                formData.append('customer_name', name);
                formData.append('paypal_order_id', 'PP_SIM_' + Date.now());

                fetch('/pay', {
                    method: 'POST',
                    body: formData
                }).then(() => {
                    window.location.href = '/?success=' + encodeURIComponent('تم محاكاة الدفع عبر PayPal بنجاح!');
                });
            }, 2000);
        }

        // إظهار النموذج اليدوي
        function showManualPayPal() {
            document.getElementById('paypal-button-container').innerHTML = `
                <div style="text-align: right; background: #f8f9fa; padding: 20px; border-radius: 10px; border: 2px dashed #0070ba;">
                    <h4>📧 إدخال بيانات PayPal يدوياً</h4>
                    <div style="margin: 15px 0;">
                        <input type="email" id="paypal_email" placeholder="بريد PayPal الإلكتروني" style="width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div style="margin: 15px 0;">
                        <input type="password" id="paypal_password" placeholder="كلمة مرور PayPal" style="width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <button onclick="submitManualPayPal()" style="background: #0070ba; color: white; border: none; padding: 12px 30px; border-radius: 5px; cursor: pointer; margin: 5px;">
                        تأكيد الدفع
                    </button>
                    <button onclick="initPayPalButton()" style="background: #6c757d; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; margin: 5px;">
                        رجوع
                    </button>
                </div>
            `;
        }

        function submitManualPayPal() {
            const email = document.getElementById('paypal_email').value;
            const password = document.getElementById('paypal_password').value;

            if (!email || !password) {
                alert('يرجى ملء جميع الحقول');
                return;
            }

            simulatePayPalPayment();
        }

        // اختيار طريقة الدفع
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                document.querySelectorAll('.payment-method').forEach(m => {
                    m.classList.remove('selected');
                });
                this.classList.add('selected');

                const methodValue = this.dataset.method;
                document.getElementById('payment_method').value = methodValue;

                // إظهار/إخفاء الأقسام
                const stripeSection = document.getElementById('stripe-section');
                const paypalSection = document.getElementById('paypal-section');
                const bankSection = document.getElementById('bank-details');
                const cashSection = document.getElementById('cash-details');

                stripeSection.style.display = 'none';
                paypalSection.style.display = 'none';
                bankSection.style.display = 'none';
                cashSection.style.display = 'none';

                if (methodValue === 'stripe') {
                    stripeSection.style.display = 'block';
                    cardElement.mount('#card-element');
                } else if (methodValue === 'paypal') {
                    paypalSection.style.display = 'block';
                    cardElement.unmount();
                    initPayPalButton();
                } else if (methodValue === 'bank_transfer') {
                    bankSection.style.display = 'block';
                    cardElement.unmount();
                } else if (methodValue === 'cash') {
                    cashSection.style.display = 'block';
                    cardElement.unmount();
                } else {
                    cardElement.unmount();
                }
            });
        });

        // معالجة النموذج
        var form = document.getElementById('payment-form');
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            const paymentMethod = document.getElementById('payment_method').value;
            const submitBtn = document.getElementById('submit-btn');

            submitBtn.disabled = true;
            submitBtn.textContent = 'جاري المعالجة...';

            if (paymentMethod === 'stripe') {
                // معالجة Stripe
                stripe.createToken(cardElement).then(function(result) {
                    if (result.error) {
                        alert(result.error.message);
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'إتمام عملية الدفع';
                    } else {
                        document.getElementById('stripeToken').value = result.token.id;
                        form.submit();
                    }
                });
            } else if (paymentMethod === 'paypal') {
                // PayPal يتم معالجته عبر JavaScript
                alert('يرجى استخدام أزرار PayPal أعلى النموذج');
                submitBtn.disabled = false;
                submitBtn.textContent = 'إتمام عملية الدفع';
            } else {
                // طرق الدفع الأخرى (بنكي، نقدي)
                form.submit();
            }
        });

        // اختيار أول طريقة دفع افتراضياً
        document.querySelector('.payment-method').click();
    </script>
</body>
</html>
