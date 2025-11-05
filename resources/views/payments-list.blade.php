<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المدفوعات</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            direction: rtl;
            background: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: #2c3e50;
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 2rem;
        }
        .content {
            padding: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 15px;
            text-align: right;
            border-bottom: 1px solid #e0e0e0;
        }
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }
        .status-completed { color: #27ae60; font-weight: 600; }
        .status-pending { color: #f39c12; font-weight: 600; }
        .status-failed { color: #e74c3c; font-weight: 600; }
        .method-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .method-stripe { background: #6366f1; color: white; }
        .method-paypal { background: #003087; color: white; }
        .method-bank { background: #059669; color: white; }
        .method-cash { background: #d97706; color: white; }
        .nav-links {
            text-align: center;
            margin-top: 30px;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 سجل المدفوعات</h1>
        </div>

        <div class="content">
            @if($payments->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>العميل</th>
                        <th>المبلغ</th>
                        <th>طريقة الدفع</th>
                        <th>الحالة</th>
                        <th>رقم العملية</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                    <tr>
                        <td>{{ $payment->id }}</td>
                        <td>
                            <div>{{ $payment->customer_name }}</div>
                            <div style="color: #666; font-size: 12px;">{{ $payment->customer_email }}</div>
                        </td>
                        <td>${{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @php
                                $methodClasses = [
                                    'stripe' => 'method-stripe',
                                    'paypal' => 'method-paypal',
                                    'bank_transfer' => 'method-bank',
                                    'cash' => 'method-cash'
                                ];
                            @endphp
                            <span class="method-badge {{ $methodClasses[$payment->payment_method] ?? 'method-stripe' }}">
                                {{ $payment->payment_method }}
                            </span>
                        </td>
                        <td>
                            @if($payment->status == 'completed')
                                <span class="status-completed">✅ مكتمل</span>
                            @elseif($payment->status == 'pending')
                                <span class="status-pending">⏳ قيد الانتظار</span>
                            @else
                                <span class="status-failed">❌ فاشل</span>
                            @endif
                        </td>
                        <td>{{ $payment->payment_gateway_id ?? 'N/A' }}</td>
                        <td>{{ $payment->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div style="text-align: center; padding: 50px; color: #666;">
                <h3>لا توجد مدفوعات حتى الآن</h3>
                <p>قم بإجراء عملية دفع أولى لعرضها هنا</p>
            </div>
            @endif

            <div class="nav-links">
                <a href="/">العودة للدفع</a>
            </div>
        </div>
    </div>
</body>
</html>
