<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Transaction;
use App\Models\User;
use App\Services\FinancialReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected FinancialReportService $reportService
    ) {}

    public function index(Request $request)
    {
        $currentUser = auth()->user();
        if (!$currentUser) {
            return redirect()->route('login');
        }

        $company = $this->getActiveCompany();
        $currentRole = $currentUser->getRoleInCompany($company->id);

        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        if (in_array($currentRole, ['cashier', 'staff'])) {
            $today = Carbon::today()->toDateString();
            $userId = $currentUser?->id;

            // Cek apakah ada data yang spesifik diinput oleh user staff ini
            $hasUserStaffData = Sale::where('company_id', $company->id)->where('created_by', $userId)->exists()
                || Transaction::where('company_id', $company->id)->where('created_by', $userId)->exists()
                || Purchase::where('company_id', $company->id)->where('created_by', $userId)->exists();

            // Jika ada data shift user staff ini, filter ke user tersebut.
            // Jika belum ada data dari staff ini (misal login lewat switcher role saat testing), tampilkan data shift terminal company hari ini agar data kasir yang baru dibuat langsung tampil.
            $filterByUser = $hasUserStaffData;

            // 1. Pemasukan Kas Hari Ini (Kas Masuk Manual + Penjualan POS Kasir)
            $todayTrxIncome = (float) Transaction::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereDate('date', $today)
                ->where('type', 'income')
                ->sum('amount');

            $todaySaleIncome = (float) Sale::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereDate('date', $today)
                ->sum('paid_amount');

            $todayIncome = $todayTrxIncome + $todaySaleIncome;

            // 2. Pengeluaran Kas Hari Ini (Kas Keluar Manual + Pembelian Kulakan Tunai)
            $todayTrxExpense = (float) Transaction::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereDate('date', $today)
                ->where('type', 'expense')
                ->sum('amount');

            $todayPurchaseExpense = (float) Purchase::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereDate('date', $today)
                ->sum('paid_amount');

            $todayExpense = $todayTrxExpense + $todayPurchaseExpense;

            // 3. Jumlah Struk / Transaksi Hari Ini
            $todayCount = Transaction::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereDate('date', $today)
                ->count()
                + Sale::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereDate('date', $today)
                ->count()
                + Purchase::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereDate('date', $today)
                ->count();

            // 4. Saldo Kas di Laci / Posisi Kas Kasir Hari Ini (Net Uang Masuk - Uang Keluar)
            $drawerCash = $todayIncome - $todayExpense;

            // 5. Data Bulan Ini
            $monthTrxIncome = (float) Transaction::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereMonth('date', Carbon::now()->month)
                ->whereYear('date', Carbon::now()->year)
                ->where('type', 'income')
                ->sum('amount');

            $monthSaleIncome = (float) Sale::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereMonth('date', Carbon::now()->month)
                ->whereYear('date', Carbon::now()->year)
                ->sum('paid_amount');

            $monthIncome = $monthTrxIncome + $monthSaleIncome;

            $monthCount = Transaction::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereMonth('date', Carbon::now()->month)
                ->whereYear('date', Carbon::now()->year)
                ->count()
                + Sale::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereMonth('date', Carbon::now()->month)
                ->whereYear('date', Carbon::now()->year)
                ->count()
                + Purchase::where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->whereMonth('date', Carbon::now()->month)
                ->whereYear('date', Carbon::now()->year)
                ->count();

            // 6. Tren 7 Hari
            $chartDays = [];
            $chartIncomes = [];
            $chartExpenses = [];
            for ($i = 6; $i >= 0; $i--) {
                $d = Carbon::today()->subDays($i);
                $dStr = $d->toDateString();
                $chartDays[] = $d->isoFormat('D MMM');

                $inc = (float) Transaction::where('company_id', $company->id)
                    ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                    ->whereDate('date', $dStr)
                    ->where('type', 'income')
                    ->sum('amount')
                    + (float) Sale::where('company_id', $company->id)
                    ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                    ->whereDate('date', $dStr)
                    ->sum('paid_amount');

                $exp = (float) Transaction::where('company_id', $company->id)
                    ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                    ->whereDate('date', $dStr)
                    ->where('type', 'expense')
                    ->sum('amount')
                    + (float) Purchase::where('company_id', $company->id)
                    ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                    ->whereDate('date', $dStr)
                    ->sum('paid_amount');

                $chartIncomes[] = $inc;
                $chartExpenses[] = $exp;
            }

            // 7. Ambil 10 Transaksi Terakhir (Kombinasi Sale POS dan Transaction Kas)
            $recentSales = Sale::with(['contact', 'paymentMethod'])
                ->where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->orderByDesc('date')
                ->orderByDesc('id')
                ->take(10)
                ->get();

            $recentTrx = Transaction::with(['debitAccount', 'creditAccount', 'contact'])
                ->where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->orderByDesc('date')
                ->orderByDesc('time')
                ->take(10)
                ->get();

            $mergedRecent = collect();

            foreach ($recentSales as $s) {
                $payType = match($s->payment_type) {
                    'cash' => 'Tunai (Kas Laci)',
                    'transfer' => 'Transfer Bank',
                    'qris' => 'QRIS',
                    'credit' => 'Tempo (Piutang)',
                    default => ucfirst($s->payment_type ?? 'Tunai')
                };
                $mergedRecent->push((object)[
                    'id' => $s->id,
                    'is_sale' => true,
                    'transaction_number' => $s->invoice_number,
                    'date' => $s->date instanceof Carbon ? $s->date : Carbon::parse($s->date),
                    'time' => $s->time ? substr($s->time, 0, 5) : '',
                    'type' => 'income',
                    'type_badge' => 'Penjualan POS',
                    'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'debit_account_name' => $s->paymentMethod?->name ?? $payType,
                    'credit_account_name' => 'Pendapatan Penjualan',
                    'debitAccount' => (object)['name' => $s->paymentMethod?->name ?? $payType],
                    'creditAccount' => (object)['name' => 'Pendapatan Penjualan'],
                    'notes' => $s->notes ?: 'Kasir POS (' . $payType . ')',
                    'contact_name' => $s->contact?->name ?? ($s->customer_name ?: 'Pelanggan Umum'),
                    'contact' => (object)['name' => $s->contact?->name ?? ($s->customer_name ?: 'Pelanggan Umum')],
                    'amount' => (float) $s->total_amount,
                    'status_label' => match($s->payment_status) {
                        'paid' => 'Lunas',
                        'partial' => 'Sebagian',
                        default => 'Belum Lunas'
                    },
                    'status_class' => $s->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600',
                    'show_url' => route('sales.show', $s->id),
                    'thermal_url' => route('sales.thermal', $s->id),
                    'timestamp' => Carbon::parse(($s->date instanceof Carbon ? $s->date->format('Y-m-d') : $s->date) . ' ' . ($s->time ?: '00:00:00'))->timestamp,
                ]);
            }

            foreach ($recentTrx as $t) {
                $mergedRecent->push((object)[
                    'id' => $t->id,
                    'is_sale' => false,
                    'transaction_number' => $t->transaction_number,
                    'date' => $t->date instanceof Carbon ? $t->date : Carbon::parse($t->date),
                    'time' => $t->time ? substr($t->time, 0, 5) : '',
                    'type' => $t->type,
                    'type_badge' => match($t->type) {
                        'income' => 'Kas Masuk',
                        'expense' => 'Kas Keluar',
                        default => 'Transfer Kas'
                    },
                    'badge_class' => match($t->type) {
                        'income' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'expense' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-indigo-50 text-indigo-700 border-indigo-200'
                    },
                    'debit_account_name' => $t->debitAccount?->name ?? '-',
                    'credit_account_name' => $t->creditAccount?->name ?? '-',
                    'debitAccount' => $t->debitAccount,
                    'creditAccount' => $t->creditAccount,
                    'notes' => $t->notes ?: '-',
                    'contact_name' => $t->contact?->name,
                    'contact' => $t->contact,
                    'amount' => (float) $t->amount,
                    'status_label' => 'Tersimpan',
                    'status_class' => 'text-emerald-600',
                    'show_url' => route('transactions.history'),
                    'thermal_url' => null,
                    'timestamp' => Carbon::parse(($t->date instanceof Carbon ? $t->date->format('Y-m-d') : $t->date) . ' ' . ($t->time ?: '00:00:00'))->timestamp,
                ]);
            }

            $recentPurchases = Purchase::with(['contact', 'paymentMethod'])
                ->where('company_id', $company->id)
                ->when($filterByUser, fn($q) => $q->where('created_by', $userId))
                ->orderByDesc('date')
                ->orderByDesc('id')
                ->take(10)
                ->get();

            foreach ($recentPurchases as $p) {
                $mergedRecent->push((object)[
                    'id' => $p->id,
                    'is_sale' => false,
                    'is_purchase' => true,
                    'transaction_number' => $p->purchase_number,
                    'date' => $p->date instanceof Carbon ? $p->date : Carbon::parse($p->date),
                    'time' => $p->created_at ? $p->created_at->format('H:i') : '',
                    'type' => 'expense',
                    'type_badge' => 'Pembelian Kulakan',
                    'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200',
                    'debit_account_name' => 'Persediaan / Beban Barang',
                    'credit_account_name' => $p->paymentMethod?->name ?? 'Kas Laci (Tunai)',
                    'debitAccount' => (object)['name' => 'Persediaan / Beban Barang'],
                    'creditAccount' => (object)['name' => $p->paymentMethod?->name ?? 'Kas Laci (Tunai)'],
                    'notes' => $p->notes ?: 'Pembelian Kulakan Barang',
                    'contact_name' => $p->contact?->name ?? 'Vendor / Supplier',
                    'contact' => (object)['name' => $p->contact?->name ?? 'Vendor / Supplier'],
                    'amount' => (float) $p->total_amount,
                    'status_label' => match($p->payment_status) {
                        'paid' => 'Lunas',
                        'partial' => 'Sebagian',
                        default => 'Belum Lunas'
                    },
                    'status_class' => $p->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600',
                    'show_url' => route('purchases.index'),
                    'thermal_url' => null,
                    'timestamp' => Carbon::parse(($p->date instanceof Carbon ? $p->date->format('Y-m-d') : $p->date) . ' ' . ($p->created_at ? $p->created_at->format('H:i:s') : '00:00:00'))->timestamp,
                ]);
            }

            $recentTransactions = $mergedRecent->sortByDesc('timestamp')->take(10)->values();

            $cashierData = [
                'today_income' => $todayIncome,
                'today_income_fmt' => 'Rp ' . number_format($todayIncome, 0, ',', '.'),
                'today_expense' => $todayExpense,
                'today_expense_fmt' => 'Rp ' . number_format($todayExpense, 0, ',', '.'),
                'drawer_cash' => $drawerCash,
                'drawer_cash_fmt' => 'Rp ' . number_format($drawerCash, 0, ',', '.'),
                'today_count' => $todayCount,
                'month_income' => $monthIncome,
                'month_income_fmt' => 'Rp ' . number_format($monthIncome, 0, ',', '.'),
                'month_count' => $monthCount,
                'chart_days' => $chartDays,
                'chart_incomes' => $chartIncomes,
                'chart_expenses' => $chartExpenses,
                'recent_transactions' => $recentTransactions,
            ];

            return view('dashboard.index', compact('company', 'currentRole', 'currentUser', 'cashierData', 'startDate', 'endDate'));
        }

        $summary = $this->reportService->getDashboardSummary($company->id, $startDate, $endDate);

        return view('dashboard.index', compact('company', 'summary', 'startDate', 'endDate', 'currentRole', 'currentUser'));
    }

    public function switchCompany(Request $request)
    {
        $companies = Company::all();
        return view('company.index', compact('companies'));
    }
}

