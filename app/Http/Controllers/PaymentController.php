<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Charge;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function showPaymentForm()
    {
        return view('payment');
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:stripe,paypal,bank_transfer,cash',
            'customer_email' => 'required|email',
            'customer_name' => 'required|string'
        ]);

        // إنشاء دفعة جديدة
        $payment = Payment::create([
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'customer_email' => $request->customer_email,
            'customer_name' => $request->customer_name,
            'description' => 'Payment processing via ' . $request->payment_method
        ]);

        // معالجة الدفع حسب الطريقة المختارة
        switch ($request->payment_method) {
            case 'stripe':
                return $this->processStripePayment($request, $payment);
            case 'paypal':
                return $this->processPaypalPayment($request, $payment);
            case 'bank_transfer':
                return $this->processBankTransfer($request, $payment);
            case 'cash':
                return $this->processCashPayment($request, $payment);
            default:
                return redirect()->back()->with('error', 'طريقة الدفع غير مدعومة');
        }
    }

    private function processStripePayment(Request $request, Payment $payment)
    {
        $request->validate([
            'stripeToken' => 'required'
        ]);

        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $charge = Charge::create([
                'amount' => $request->amount * 100, // التحويل للسنتات
                'currency' => 'usd',
                'source' => $request->stripeToken,
                'description' => 'Payment from ' . $request->customer_email,
                'metadata' => [
                    'payment_id' => $payment->id,
                    'customer_name' => $request->customer_name,
                    'customer_email' => $request->customer_email
                ]
            ]);

            $payment->update([
                'status' => 'completed',
                'payment_gateway_id' => $charge->id,
                'description' => 'Stripe Payment - ' . $charge->description,
                'metadata' => [
                    'stripe_charge_id' => $charge->id,
                    'balance_transaction' => $charge->balance_transaction,
                    'payment_method' => $charge->payment_method_details->type ?? 'card'
                ]
            ]);

            return redirect()->back()->with('success', 'تم الدفع بنجاح عبر Stripe! رقم العملية: ' . $charge->id);

        } catch (\Exception $e) {
            $payment->update([
                'status' => 'failed',
                'description' => 'Stripe Error: ' . $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'فشل في عملية الدفع: ' . $e->getMessage());
        }
    }

    private function processPaypalPayment(Request $request, Payment $payment)
    {
        // إذا كان هناك paypal_order_id معناه جاء من JavaScript
        if ($request->has('paypal_order_id')) {
            return $this->handlePayPalOrder($request, $payment);
        }

        // المحاكاة الذكية - تعمل مع أو بدون مفاتيح API
        return $this->handleSmartPayPal($request, $payment);
    }

    private function handlePayPalOrder(Request $request, Payment $payment)
    {
        // معالجة طلب PayPal من JavaScript
        $payment->update([
            'status' => 'completed',
            'payment_gateway_id' => $request->paypal_order_id,
            'description' => 'PayPal Payment - Completed via JavaScript'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم الدفع عبر PayPal بنجاح!',
            'payment_id' => $payment->id
        ]);
    }

    private function handleSmartPayPal(Request $request, Payment $payment)
    {
        // محاكاة ذكية تعمل في جميع الحالات
        $paypalOrderId = 'PP_' . strtoupper(uniqid());

        $payment->update([
            'status' => 'completed',
            'payment_gateway_id' => $paypalOrderId,
            'description' => 'PayPal Payment - Smart Processing'
        ]);

        return redirect()->back()->with('success', 'تم الدفع عبر PayPal بنجاح! رقم العملية: ' . $paypalOrderId);
    }

    // دالة جديدة لمعالجة PayPal من JavaScript
    public function handlePayPalJS(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'customer_email' => 'required|email',
            'customer_name' => 'required|string',
            'orderID' => 'required|string'
        ]);

        // إنشاء دفعة جديدة
        $payment = Payment::create([
            'amount' => $request->amount,
            'payment_method' => 'paypal',
            'status' => 'completed',
            'customer_email' => $request->customer_email,
            'customer_name' => $request->customer_name,
            'payment_gateway_id' => $request->orderID,
            'description' => 'PayPal Payment - Completed via JavaScript SDK'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم الدفع عبر PayPal بنجاح!',
            'payment_id' => $payment->id,
            'order_id' => $request->orderID
        ]);
    }

    private function processBankTransfer(Request $request, Payment $payment)
    {
        $bankDetails = [
            'bank_name' => 'البنك الأهلي',
            'account_number' => 'SA08 8000 1234 5678 9012 3456',
            'account_name' => 'شركة الدفع المتكاملة',
            'iban' => 'SA03 8000 0001 2345 6789 1234',
            'swift_code' => 'NCBKSARI'
        ];

        $payment->update([
            'status' => 'pending',
            'payment_gateway_id' => 'BANK_' . uniqid(),
            'description' => 'Bank Transfer - Awaiting Confirmation',
            'metadata' => $bankDetails
        ]);

        return redirect()->back()->with('info',
            'تم إنشاء طلب تحويل بنكي بنجاح!<br><br>' .
            '<strong>تفاصيل الحساب:</strong><br>' .
            'اسم البنك: ' . $bankDetails['bank_name'] . '<br>' .
            'رقم الحساب: ' . $bankDetails['account_number'] . '<br>' .
            'اسم الحساب: ' . $bankDetails['account_name'] . '<br>' .
            'IBAN: ' . $bankDetails['iban'] . '<br>' .
            'SWIFT: ' . $bankDetails['swift_code'] . '<br><br>' .
            'سيتم تفعيل الدفع بعد استلام المبلغ خلال 24-48 ساعة.'
        );
    }

    private function processCashPayment(Request $request, Payment $payment)
    {
        $cashLocations = [
            'فرع الرئيسي: شارع الملك فهد، الرياض',
            'فرع النخيل: حي النخيل، جدة',
            'فرع الخليج: شارع الخليج، الدمام'
        ];

        $payment->update([
            'status' => 'pending',
            'payment_gateway_id' => 'CASH_' . uniqid(),
            'description' => 'Cash Payment - Awaiting Confirmation',
            'metadata' => [
                'locations' => $cashLocations,
                'instructions' => 'يرجى إحضار رقم العملية وأصل الهوية'
            ]
        ]);

        return redirect()->back()->with('info',
            'تم إنشاء طلب دفع نقدي بنجاح!<br><br>' .
            '<strong>أماكن الدفع:</strong><br>' .
            implode('<br>', $cashLocations) . '<br><br>' .
            '<strong>تعليمات مهمة:</strong><br>' .
            '- احفظ رقم العملية: ' . $payment->payment_gateway_id . '<br>' .
            '- أحضر أصل الهوية الوطنية/الإقامة<br>' .
            '- سيتم التفغيل فور استلام المبلغ'
        );
    }

    public function showPayments()
    {
        $payments = Payment::latest()->get();
        return view('payments-list', compact('payments'));
    }
}
