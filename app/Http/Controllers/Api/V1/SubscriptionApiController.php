<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\SaasPaymentSetting;
use App\Models\SaasPlan;
use App\Models\SubscriptionInvoice;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SubscriptionApiController extends Controller
{
    /**
     * 1. Ambil Informasi Paket Langganan & Status Perusahaan (GET /v1/subscription/plans)
     */
    public function plans(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $company = Company::find($companyId) ?? $this->getActiveCompany();

        $plans = SaasPlan::where('is_active', true)->get()->map(function ($p) {
            return [
                'code' => $p->code,
                'name' => $p->name,
                'price_monthly' => (float) $p->price_monthly,
                'price_monthly_formatted' => 'Rp ' . number_format($p->price_monthly, 0, ',', '.'),
                'discount_6_months' => (int) $p->discount_6_months,
                'discount_12_months' => (int) $p->discount_12_months,
                'max_branches' => $p->max_branches,
                'description' => $p->description,
                'features' => $p->features ?? [],
            ];
        });

        $paymentSettings = SaasPaymentSetting::getSettings();

        $gateways = [];
        $gateways[] = [
            'id' => 'midtrans',
            'name' => 'Midtrans Payment Gateway',
            'badge' => 'Otomatis',
            'subtitle' => 'QRIS, GoPay, ShopeePay, Virtual Account & Kartu Kredit',
            'is_default' => true,
        ];
        $gateways[] = [
            'id' => 'xendit',
            'name' => 'Xendit Invoice',
            'badge' => 'Otomatis',
            'subtitle' => 'VA Multi-Bank (BCA, Mandiri, BNI, BRI), QRIS & e-Wallet',
            'is_default' => false,
        ];

        return response()->json([
            'status' => 'success',
            'current_subscription' => [
                'company_name' => $company->name,
                'plan' => $company->subscription_plan ?: 'premium',
                'plan_label' => $company->subscription_plan === 'standard' ? 'Standard' : 'Pro Enterprise',
                'status' => $company->subscription_status ?: 'trial',
                'is_trial' => $company->subscription_status === 'trial',
                'remaining_days' => $company->remaining_days,
                'expires_at' => $company->subscription_expires_at ? $company->subscription_expires_at->format('d/m/Y') : null,
                'subscription_state' => $company->subscription_state,
            ],
            'plans' => $plans,
            'payment_gateways' => $gateways,
        ]);
    }

    /**
     * 2. Buat Transaksi Langganan Baru & Buka Payment Gateway Midtrans / Xendit (POST /v1/subscription/renew)
     */
    public function renew(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $company = Company::find($companyId) ?? $this->getActiveCompany();
        $currentUser = $request->user();

        $validated = $request->validate([
            'plan_name' => 'required|in:standard,premium',
            'duration_months' => 'required|integer|in:1,3,6,12',
            'payment_method' => 'required|string|in:midtrans,xendit,manual_bca,manual_mandiri',
        ]);

        $plan = SaasPlan::where('code', $validated['plan_name'])->first();
        $monthlyPrice = $plan ? (float) $plan->price_monthly : ($validated['plan_name'] === 'premium' ? 150000 : 50000);
        $discount6 = $plan ? ($plan->discount_6_months / 100) : 0.10;
        $discount12 = $plan ? ($plan->discount_12_months / 100) : 0.20;

        $discount = match ((int) $validated['duration_months']) {
            12 => $discount12,
            6 => $discount6,
            default => 0.0
        };

        $totalAmount = ($monthlyPrice * (int) $validated['duration_months']) * (1 - $discount);
        $invoiceNumber = 'INV' . Carbon::now()->format('YmdHis') . rand(10, 99);

        $currentExpiry = ($company->subscription_expires_at && $company->subscription_expires_at->isFuture())
            ? $company->subscription_expires_at
            : Carbon::now();

        $newExpiry = (clone $currentExpiry)->addMonths((int) $validated['duration_months']);

        $methodLabel = match ($validated['payment_method']) {
            'midtrans' => 'Midtrans Payment Gateway (QRIS / GoPay / VA)',
            'xendit' => 'Xendit Invoice (VA Multi-Bank / QRIS / e-Wallet)',
            default => 'Payment Gateway Online',
        };

        $paymentSettings = SaasPaymentSetting::getSettings();

        // Cek apakah ada invoice pending dalam 24 jam dengan paket yang sama
        $existingInvoice = SubscriptionInvoice::where('company_id', $company->id)
            ->where('status', 'pending')
            ->where('created_at', '>=', Carbon::now()->subHours(24))
            ->latest()
            ->first();

        if ($existingInvoice && $existingInvoice->plan_name === $validated['plan_name'] && (int)$existingInvoice->duration_months === (int)$validated['duration_months']) {
            $invoice = $existingInvoice;
            $invoiceNumber = $invoice->invoice_number;
            $snapToken = $invoice->snap_token;
            $snapRedirectUrl = $invoice->snap_redirect_url;
        } else {
            if ($existingInvoice) {
                $existingInvoice->update(['status' => 'rejected']);
            }

            $invoice = SubscriptionInvoice::create([
                'company_id' => $company->id,
                'invoice_number' => $invoiceNumber,
                'plan_name' => $validated['plan_name'],
                'duration_months' => (int) $validated['duration_months'],
                'amount' => $totalAmount,
                'status' => 'pending',
                'description' => 'Perpanjangan Paket ' . ($validated['plan_name'] === 'premium' ? 'Pro Enterprise' : 'Standard') . ' (' . $validated['duration_months'] . ' Bulan)',
                'payment_method' => $methodLabel,
                'start_date' => $currentExpiry,
                'end_date' => $newExpiry,
                'paid_at' => null,
                'created_by' => $currentUser?->id,
            ]);

            $snapToken = null;
            $snapRedirectUrl = null;
        }

        // 1. Eksekusi Pembayaran via Midtrans
        if ($validated['payment_method'] === 'midtrans' && !empty($paymentSettings->midtrans_server_key)) {
            if (!$snapRedirectUrl) {
                try {
                    $endpoint = $paymentSettings->midtrans_is_production
                        ? 'https://app.midtrans.com/snap/v1/transactions'
                        : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

                    $res = Http::timeout(6)
                        ->withBasicAuth(trim($paymentSettings->midtrans_server_key), '')
                        ->post($endpoint, [
                            'transaction_details' => [
                                'order_id' => $invoiceNumber,
                                'gross_amount' => (int) $totalAmount,
                            ],
                            'customer_details' => [
                                'first_name' => $company->name,
                                'email' => $currentUser?->email ?? 'billing@akuntansiku.com',
                            ],
                            'item_details' => [
                                [
                                    'id' => $validated['plan_name'],
                                    'price' => (int) $totalAmount,
                                    'quantity' => 1,
                                    'name' => 'Langganan ' . ($validated['plan_name'] === 'premium' ? 'Pro Enterprise' : 'Standard'),
                                ]
                            ]
                        ]);

                    if ($res->successful()) {
                        $snapToken = $res->json('token');
                        $snapRedirectUrl = $res->json('redirect_url');
                        $invoice->update([
                            'snap_token' => $snapToken,
                            'snap_redirect_url' => $snapRedirectUrl,
                        ]);
                    }
                } catch (\Throwable $e) {
                    // Fallback handled below
                }
            }
        }

        // 2. Eksekusi Pembayaran via Xendit
        if ($validated['payment_method'] === 'xendit' && !empty($paymentSettings->xendit_secret_key)) {
            if (!$snapRedirectUrl) {
                try {
                    $res = Http::timeout(6)
                        ->withBasicAuth(trim($paymentSettings->xendit_secret_key), '')
                        ->post('https://api.xendit.co/v2/invoices', [
                            'external_id' => $invoiceNumber,
                            'amount' => (int) $totalAmount,
                            'payer_email' => $currentUser?->email ?? 'billing@akuntansiku.com',
                            'description' => 'Langganan Paket ' . ($validated['plan_name'] === 'premium' ? 'Pro Enterprise' : 'Standard') . ' (' . $validated['duration_months'] . ' Bulan)',
                            'success_redirect_url' => url('/subscription'),
                            'failure_redirect_url' => url('/subscription'),
                        ]);

                    if ($res->successful() && $res->json('invoice_url')) {
                        $snapRedirectUrl = $res->json('invoice_url');
                        $invoice->update([
                            'snap_redirect_url' => $snapRedirectUrl,
                        ]);
                    }
                } catch (\Throwable $e) {
                    // Fallback handled below
                }
            }
        }

        // Fallback jika payment gateway dalam mode simulator atau offline key
        if (!$snapRedirectUrl) {
            $snapRedirectUrl = url('/subscription/invoice/' . $invoice->id);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Tagihan langganan berhasil disiapkan. Silakan lakukan pembayaran.',
            'payment_url' => $snapRedirectUrl,
            'snap_token' => $snapToken,
            'invoice' => [
                'id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'amount' => $totalAmount,
                'amount_formatted' => 'Rp ' . number_format($totalAmount, 0, ',', '.'),
                'plan_name' => $validated['plan_name'],
                'plan_label' => $validated['plan_name'] === 'premium' ? 'Pro Enterprise' : 'Standard',
                'duration_months' => (int) $validated['duration_months'],
                'payment_method' => $validated['payment_method'],
                'method_label' => $methodLabel,
                'status' => $invoice->status,
            ]
        ]);
    }

    /**
     * 3. Cek Status Pembayaran Tagihan (GET /v1/subscription/invoices/{id}/status)
     */
    public function checkStatus(Request $request, int $id): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $company = Company::find($companyId) ?? $this->getActiveCompany();

        $invoice = SubscriptionInvoice::where('company_id', $company->id)->where('id', $id)->first();

        if (!$invoice) {
            return response()->json(['status' => 'error', 'message' => 'Tagihan tidak ditemukan.'], 404);
        }

        return response()->json([
            'status' => 'success',
            'invoice' => [
                'id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'status' => $invoice->status,
                'is_paid' => $invoice->status === 'paid',
                'amount_formatted' => 'Rp ' . number_format($invoice->amount, 0, ',', '.'),
            ],
            'company' => [
                'plan' => $company->subscription_plan,
                'status' => $company->subscription_status,
                'remaining_days' => $company->remaining_days,
                'expires_at' => $company->subscription_expires_at ? $company->subscription_expires_at->format('d/m/Y') : null,
            ]
        ]);
    }

    /**
     * 4. Webhook / Notification Handler Midtrans (POST /v1/subscription/midtrans-notification)
     */
    public function handleMidtransNotification(Request $request): JsonResponse
    {
        $payload = $request->all();
        Log::info('Midtrans Webhook Received:', $payload);

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');

        if (empty($orderId)) {
            return response()->json(['status' => 'error', 'message' => 'Missing order_id'], 400);
        }

        $paymentSettings = SaasPaymentSetting::getSettings();
        $serverKey = trim($paymentSettings->midtrans_server_key ?? '');

        // Verifikasi Signature Key Midtrans: sha512(order_id + status_code + gross_amount + ServerKey)
        if (!empty($serverKey) && !empty($signatureKey)) {
            $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
            if (!hash_equals($expectedSignature, $signatureKey)) {
                Log::warning("Midtrans Webhook: Invalid signature for Order ID {$orderId}");
                return response()->json(['status' => 'error', 'message' => 'Invalid signature key'], 403);
            }
        }

        $invoice = SubscriptionInvoice::where('invoice_number', $orderId)->first();
        if (!$invoice) {
            Log::warning("Midtrans Webhook: Invoice not found for Order ID {$orderId}");
            return response()->json(['status' => 'error', 'message' => 'Invoice not found'], 404);
        }

        // Tangani status transaksi dari Midtrans
        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $this->markInvoicePaid($invoice);
            }
        } elseif ($transactionStatus === 'settlement') {
            $this->markInvoicePaid($invoice);
        } elseif ($transactionStatus === 'pending') {
            $invoice->update(['status' => 'pending']);
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $invoice->update(['status' => 'cancelled']);
        }

        return response()->json([
            'status' => 'success',
            'message' => "Webhook processed successfully for {$orderId}",
            'transaction_status' => $transactionStatus,
        ]);
    }

    /**
     * Helper untuk memproses aktivasi langganan invoice
     */
    private function markInvoicePaid(SubscriptionInvoice $invoice): void
    {
        if ($invoice->status === 'paid') {
            return;
        }

        $invoice->update([
            'status' => 'paid',
            'paid_at' => Carbon::now(),
            'payment_method' => 'midtrans',
        ]);

        $company = $invoice->company;
        if ($company) {
            $company->update([
                'subscription_status' => 'active',
                'subscription_plan' => $invoice->plan_name,
                'plan_type' => $invoice->plan_name === 'standard' ? 'free' : 'premium',
                'subscription_expires_at' => $invoice->end_date,
            ]);
        }

        Log::info("Midtrans Webhook: Invoice {$invoice->invoice_number} successfully marked as PAID. Company ID: {$invoice->company_id}");
    }
}
