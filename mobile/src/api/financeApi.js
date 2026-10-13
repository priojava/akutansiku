import { apiRequest } from './client';

export const financeApi = {
  /**
   * Fetch executive dashboard summary (Kas & Bank, Laba Rugi, Piutang, Hutang)
   */
  async getDashboardSummary(params = {}) {
    const qs = new URLSearchParams(params).toString();
    return await apiRequest(`/dashboard/summary${qs ? `?${qs}` : ''}`, { method: 'GET' });
  },

  /**
   * Fetch complete master data bundle (accounts, vendors, customers, departments, payment methods)
   */
  async getMasterBundle() {
    return await apiRequest('/master-bundle', { method: 'GET' });
  },

  /**
   * Fetch transactions list with optional filter & pagination
   */
  async getTransactions({ page = 1, per_page = 20, type = null, search = '' } = {}) {
    const params = new URLSearchParams();
    params.append('page', String(page));
    params.append('per_page', String(per_page));
    if (type && type !== 'all') params.append('type', type);
    if (search && search.trim() !== '') params.append('search', search.trim());

    return await apiRequest(`/transactions?${params.toString()}`, { method: 'GET' });
  },

  /**
   * Record new transaction (Simple or Compound)
   */
  async createTransaction(payload) {
    return await apiRequest('/transactions', {
      method: 'POST',
      body: payload,
    });
  },

  /**
   * Get detail of a specific transaction
   */
  async getTransactionDetail(id) {
    return await apiRequest(`/transactions/${id}`, { method: 'GET' });
  },

  // ===================== LAPORAN KEUANGAN LENGKAP =====================

  /**
   * 1. Laporan Jurnal Umum (Audit Trail)
   */
  async getJournalReport({ start_date, end_date, type = null, search = '', account_id = null } = {}) {
    const params = new URLSearchParams();
    if (start_date) params.append('start_date', start_date);
    if (end_date) params.append('end_date', end_date);
    if (type) params.append('type', type);
    if (search) params.append('search', search);
    if (account_id) params.append('account_id', String(account_id));
    return await apiRequest(`/reports/journal?${params.toString()}`, { method: 'GET' });
  },

  /**
   * 2. Laporan Laba Rugi (Profit & Loss / P&L)
   */
  async getProfitAndLoss({ start_date, end_date } = {}) {
    const params = new URLSearchParams();
    if (start_date) params.append('start_date', start_date);
    if (end_date) params.append('end_date', end_date);
    return await apiRequest(`/reports/profit-loss?${params.toString()}`, { method: 'GET' });
  },

  /**
   * 3. Laporan Neraca Keuangan (Balance Sheet)
   */
  async getBalanceSheet({ as_of_date } = {}) {
    const params = new URLSearchParams();
    if (as_of_date) params.append('as_of_date', as_of_date);
    return await apiRequest(`/reports/balance-sheet?${params.toString()}`, { method: 'GET' });
  },

  /**
   * 4. Laporan Arus Kas (Cash Flow)
   */
  async getCashFlow({ start_date, end_date } = {}) {
    const params = new URLSearchParams();
    if (start_date) params.append('start_date', start_date);
    if (end_date) params.append('end_date', end_date);
    return await apiRequest(`/reports/cash-flow?${params.toString()}`, { method: 'GET' });
  },

  /**
   * 5. Laporan Neraca Saldo (Trial Balance)
   */
  async getTrialBalance({ start_date, end_date } = {}) {
    const params = new URLSearchParams();
    if (start_date) params.append('start_date', start_date);
    if (end_date) params.append('end_date', end_date);
    return await apiRequest(`/reports/trial-balance?${params.toString()}`, { method: 'GET' });
  },

  /**
   * 6. Laporan Buku Besar (General Ledger)
   */
  async getGeneralLedger({ start_date, end_date, account_id = null } = {}) {
    const params = new URLSearchParams();
    if (start_date) params.append('start_date', start_date);
    if (end_date) params.append('end_date', end_date);
    if (account_id) params.append('account_id', String(account_id));
    return await apiRequest(`/reports/general-ledger?${params.toString()}`, { method: 'GET' });
  },

  /**
   * 7. Laporan Beban Operasional (Operating Expenses)
   */
  async getOperatingExpenses({ start_date, end_date } = {}) {
    const params = new URLSearchParams();
    if (start_date) params.append('start_date', start_date);
    if (end_date) params.append('end_date', end_date);
    return await apiRequest(`/reports/operating-expenses?${params.toString()}`, { method: 'GET' });
  },
};
