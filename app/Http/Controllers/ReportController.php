<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Company;
use App\Models\Tag;
use App\Services\FinancialReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        protected FinancialReportService $reportService
    ) {}

    public function profitAndLoss(Request $request)
    {
        $company = $this->getActiveCompany();
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $tagId = $request->input('tag_id') ? intval($request->input('tag_id')) : null;
        $projectId = $request->input('project_id') ? intval($request->input('project_id')) : null;
        $departmentId = $request->input('department_id') ? intval($request->input('department_id')) : null;
        $viewMode = $request->input('view_mode', 'standard'); // 'standard' or 'by_project'
        $groupBy = $request->input('group_by', 'department'); // 'department', 'project', 'tag', 'month'
        
        $selectedIds = $request->input('selected_ids', []);
        if (is_string($selectedIds)) {
            $selectedIds = array_filter(explode(',', $selectedIds));
        }
        $selectedIds = is_array($selectedIds) ? array_map('intval', $selectedIds) : [];

        $tags = Tag::where('company_id', $company->id)->orderBy('name')->get();
        $projects = class_exists(\App\Models\Project::class) ? \App\Models\Project::where('company_id', $company->id)->with('parent')->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, name')->get() : collect();
        $departments = class_exists(\App\Models\Department::class) ? \App\Models\Department::where('company_id', $company->id)->orderBy('name')->get() : collect();

        $report = $this->reportService->getProfitAndLoss($company->id, $startDate, $endDate, $tagId, $projectId, $departmentId);
        $projectReport = $this->reportService->getProfitAndLossByProject($company->id, $startDate, $endDate, $groupBy, $selectedIds);

        return view('reports.profit_loss', compact(
            'company',
            'report',
            'projectReport',
            'startDate',
            'endDate',
            'tags',
            'tagId',
            'projects',
            'projectId',
            'departments',
            'departmentId',
            'viewMode',
            'groupBy',
            'selectedIds'
        ));
    }

    public function trialBalance(Request $request)
    {
        $company = $this->getActiveCompany();
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $report = $this->reportService->getTrialBalance($company->id, $startDate, $endDate);

        return view('reports.trial_balance', compact('company', 'report', 'startDate', 'endDate'));
    }

    public function generalLedger(Request $request)
    {
        $company = $this->getActiveCompany();
        $accountId = $request->input('account_id') ? intval($request->input('account_id')) : null;
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $allAccounts = Account::where('company_id', $company->id)->where('is_active', true)->orderBy('code')->get();
        $report = $this->reportService->getGeneralLedger($company->id, $accountId, $startDate, $endDate);

        return view('reports.general_ledger', compact('company', 'allAccounts', 'accountId', 'report', 'startDate', 'endDate'));
    }

    public function cashFlow(Request $request)
    {
        $company = $this->getActiveCompany();
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $report = $this->reportService->getCashFlow($company->id, $startDate, $endDate);

        return view('reports.cash_flow', compact('company', 'report', 'startDate', 'endDate'));
    }

    public function operatingExpenses(Request $request)
    {
        $company = $this->getActiveCompany();
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $tagId = $request->input('tag_id') ? intval($request->input('tag_id')) : null;

        $tags = Tag::where('company_id', $company->id)->get();
        $report = $this->reportService->getOperatingExpenses($company->id, $startDate, $endDate, $tagId);

        return view('reports.operating_expenses', compact('company', 'report', 'startDate', 'endDate', 'tags', 'tagId'));
    }

    public function balanceSheet(Request $request)
    {
        $company = $this->getActiveCompany();
        $asOfDate = $request->input('as_of_date', $request->input('end_date', Carbon::now()->toDateString()));

        $report = $this->reportService->getBalanceSheet($company->id, $asOfDate);

        return view('reports.balance_sheet', compact('company', 'report', 'asOfDate'));
    }

    public function journal(Request $request)
    {
        $company = $this->getActiveCompany();
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $type = $request->input('type');
        $accountId = $request->input('account_id') ? intval($request->input('account_id')) : null;
        $search = $request->input('search');
        $tagId = $request->input('tag_id') ? intval($request->input('tag_id')) : null;
        $departmentId = $request->input('department_id') ? intval($request->input('department_id')) : null;
        $projectId = $request->input('project_id') ? intval($request->input('project_id')) : null;

        $tags = Tag::where('company_id', $company->id)->get();
        $departments = class_exists(\App\Models\Department::class) ? \App\Models\Department::where('company_id', $company->id)->where('is_active', true)->orderBy('name')->get() : collect();
        $projects = class_exists(\App\Models\Project::class) ? \App\Models\Project::where('company_id', $company->id)->with('parent')->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, name')->get() : collect();
        $allAccounts = Account::where('company_id', $company->id)->where('is_active', true)->orderBy('code')->get();
        
        $report = $this->reportService->getJournalReport($company->id, $startDate, $endDate, $type, $accountId, $search, $tagId, $projectId, $departmentId);

        return view('reports.journal', compact(
            'company', 
            'allAccounts', 
            'accountId', 
            'type', 
            'report', 
            'startDate', 
            'endDate', 
            'search', 
            'tags', 
            'tagId',
            'departments',
            'departmentId',
            'projects',
            'projectId'
        ));
    }

    /**
     * Laporan Penjualan (Sales Analytics, Omset, Laba Kotor & Produk Terlaris)
     */
    public function sales(Request $request)
    {
        $company = $this->getActiveCompany();
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $salesQuery = \App\Models\Sale::where('company_id', $company->id)
            ->whereBetween('date', [$startDate, $endDate]);

        $totalSales = (float) $salesQuery->sum('total_amount');
        $totalPaid = (float) $salesQuery->sum('paid_amount');
        $totalUnpaid = (float) ($salesQuery->whereIn('payment_status', ['unpaid', 'partial'])->selectRaw('SUM(total_amount - paid_amount) as sisa')->value('sisa') ?? 0);
        $totalTransactions = $salesQuery->count();

        // Top selling products
        $topProducts = \App\Models\SaleItem::whereHas('sale', function ($q) use ($company, $startDate, $endDate) {
                $q->where('company_id', $company->id)->whereBetween('date', [$startDate, $endDate]);
            })
            ->selectRaw('product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue, SUM(quantity * cost_price) as total_cogs')
            ->groupBy('product_name')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->get();

        $totalCost = $topProducts->sum('total_cogs');
        $grossProfit = $totalSales - $totalCost;

        $recentSales = \App\Models\Sale::where('company_id', $company->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->with(['contact', 'items'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('reports.sales', compact(
            'company',
            'startDate',
            'endDate',
            'totalSales',
            'totalPaid',
            'totalUnpaid',
            'totalTransactions',
            'topProducts',
            'grossProfit',
            'recentSales'
        ));
    }
}
