<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\FinancialReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportApiController extends Controller
{
    public function __construct(
        protected FinancialReportService $reportService
    ) {}

    public function dashboardSummary(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = $this->reportService->getDashboardSummary($companyId, $startDate, $endDate);

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public function profitAndLoss(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        
        $tagId = $request->filled('tag_id') ? intval($request->tag_id) : null;
        $departmentId = $request->filled('department_id') ? intval($request->department_id) : null;

        // Mendukung filter proyek utama (dengan rollup sub-proyek) maupun sub-proyek spesifik
        $projectId = null;
        if ($request->filled('sub_project_id')) {
            $projectId = intval($request->sub_project_id);
        } elseif ($request->filled('project_id')) {
            $projectId = intval($request->project_id);
        }

        $viewMode = $request->input('view_mode', 'standard'); // 'standard', 'by_project', 'matrix', 'comparative', 'all'
        $groupBy = $request->input('group_by', 'department'); // 'department', 'parent_project', 'project', 'tag', 'month'
        
        $selectedIds = $request->input('selected_ids', []);
        if (is_string($selectedIds)) {
            $selectedIds = array_filter(explode(',', $selectedIds));
        }
        $selectedIds = is_array($selectedIds) ? array_map('intval', $selectedIds) : [];

        // 1. Mode Matriks Komparatif / By Project
        if (in_array($viewMode, ['by_project', 'matrix', 'comparative'])) {
            $projectReport = $this->reportService->getProfitAndLossByProject($companyId, $startDate, $endDate, $groupBy, $selectedIds);
            return response()->json([
                'status' => 'success',
                'view_mode' => $viewMode,
                'group_by' => $groupBy,
                'data' => $projectReport,
            ]);
        }

        // 2. Laporan Standar
        $report = $this->reportService->getProfitAndLoss($companyId, $startDate, $endDate, $tagId, $projectId, $departmentId);

        // 3. Mode Lengkap (Standard + Comparative Matrix)
        if ($viewMode === 'all' || $viewMode === 'both') {
            $projectReport = $this->reportService->getProfitAndLossByProject($companyId, $startDate, $endDate, $groupBy, $selectedIds);
            return response()->json([
                'status' => 'success',
                'view_mode' => 'all',
                'data' => [
                    'standard' => $report,
                    'comparative' => $projectReport,
                ],
                'filter_applied' => [
                    'tag_id' => $tagId,
                    'project_id' => $projectId,
                    'sub_project_id' => $request->filled('sub_project_id') ? intval($request->sub_project_id) : null,
                    'department_id' => $departmentId,
                    'is_filtered' => (bool) ($tagId || $projectId || $departmentId),
                ],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'view_mode' => 'standard',
            'data' => $report,
            'filter_applied' => [
                'tag_id' => $tagId,
                'project_id' => $projectId,
                'sub_project_id' => $request->filled('sub_project_id') ? intval($request->sub_project_id) : null,
                'department_id' => $departmentId,
                'is_filtered' => (bool) ($tagId || $projectId || $departmentId),
            ],
        ]);
    }

    public function trialBalance(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = $this->reportService->getTrialBalance($companyId, $startDate, $endDate);

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public function generalLedger(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $accountId = $request->input('account_id') ? intval($request->input('account_id')) : null;
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = $this->reportService->getGeneralLedger($companyId, $accountId, $startDate, $endDate);

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public function cashFlow(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = $this->reportService->getCashFlow($companyId, $startDate, $endDate);

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public function balanceSheet(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $asOfDate = $request->input('as_of_date', $request->input('end_date', Carbon::now()->toDateString()));

        $data = $this->reportService->getBalanceSheet($companyId, $asOfDate);

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public function journal(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $type = $request->input('type');
        $accountId = $request->filled('account_id') ? intval($request->account_id) : null;
        $search = $request->input('search');
        $tagId = $request->filled('tag_id') ? intval($request->tag_id) : null;
        $departmentId = $request->filled('department_id') ? intval($request->department_id) : null;

        // Mendukung filter proyek utama maupun sub-proyek spesifik
        $projectId = null;
        if ($request->filled('sub_project_id')) {
            $projectId = intval($request->sub_project_id);
        } elseif ($request->filled('project_id')) {
            $projectId = intval($request->project_id);
        }

        $data = $this->reportService->getJournalReport($companyId, $startDate, $endDate, $type, $accountId, $search, $tagId, $projectId, $departmentId);

        return response()->json([
            'status' => 'success',
            'data' => $data,
            'filter_applied' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'type' => $type,
                'account_id' => $accountId,
                'tag_id' => $tagId,
                'project_id' => $projectId,
                'sub_project_id' => $request->filled('sub_project_id') ? intval($request->sub_project_id) : null,
                'department_id' => $departmentId,
                'search' => $search,
                'is_filtered' => (bool) ($type || $accountId || $tagId || $projectId || $departmentId || $search),
            ],
        ]);
    }

    public function operatingExpenses(Request $request): JsonResponse
    {
        $companyId = $this->getCompanyId($request);
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $tagId = $request->input('tag_id') ? intval($request->input('tag_id')) : null;

        $data = $this->reportService->getOperatingExpenses($companyId, $startDate, $endDate, $tagId);

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }
}

