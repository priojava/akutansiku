import React, { useState, useEffect, useCallback, useMemo } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  TouchableOpacity,
  ActivityIndicator,
  RefreshControl,
  TextInput,
  Platform,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { colors } from '../theme/colors';
import { financeApi } from '../api/financeApi';
import { formatRupiah, formatDateIndo } from '../utils/formatters';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';

const REPORT_MENUS = [
  { id: 'profit_loss', label: 'Laba Rugi', icon: 'trending-up', color: colors.income },
  { id: 'balance_sheet', label: 'Neraca Keuangan', icon: 'scale', color: colors.asset },
  { id: 'journal', label: 'Jurnal Umum', icon: 'receipt', color: colors.journal },
  { id: 'cash_flow', label: 'Arus Kas', icon: 'cash', color: colors.transfer },
  { id: 'trial_balance', label: 'Neraca Saldo', icon: 'grid', color: colors.primaryLight },
  { id: 'general_ledger', label: 'Buku Besar', icon: 'book', color: colors.accentPurple },
  { id: 'expenses', label: 'Beban Operasional', icon: 'pie-chart', color: colors.expense },
];

const PERIOD_OPTIONS = [
  { id: 'today', label: 'Hari Ini' },
  { id: 'this_week', label: 'Minggu Ini' },
  { id: 'this_month', label: 'Bulan Ini' },
  { id: 'last_month', label: 'Bulan Lalu' },
  { id: 'this_quarter', label: 'Kuartal Ini (Q)' },
  { id: 'this_year', label: 'Tahun Ini' },
  { id: 'last_year', label: 'Tahun Lalu' },
  { id: 'all_time', label: 'Semua Periode' },
  { id: 'custom', label: 'Kustom Tanggal ✏️' },
];

// Helper to safely extract numeric total from either number or { total: number }
function getVal(v) {
  if (v === null || v === undefined) return 0;
  if (typeof v === 'number') return v;
  if (typeof v === 'object' && v.total !== undefined) {
    if (typeof v.total === 'number') return v.total;
    if (typeof v.total === 'object' && v.total.total !== undefined) return Number(v.total.total) || 0;
    return Number(v.total) || 0;
  }
  return Number(v) || 0;
}

function useReportStyles() {
  const { colors: c, isDark } = useTheme();
  return useMemo(() => getStyles(c, isDark), [c, isDark]);
}

export default function ReportsScreen() {
  const auth = typeof useAuth === 'function' ? (useAuth() || {}) : {};
  const activeCompany = auth?.activeCompany || null;
  const styles = useReportStyles();
  const [selectedReport, setSelectedReport] = useState('profit_loss');
  const [periodFilter, setPeriodFilter] = useState('this_month');
  const [customStartDate, setCustomStartDate] = useState('');
  const [customEndDate, setCustomEndDate] = useState('');

  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [reportData, setReportData] = useState(null);

  // Journal specific
  const [journalSearch, setJournalSearch] = useState('');

  // General Ledger specific
  const [selectedLedgerAccountId, setSelectedLedgerAccountId] = useState(null);

  const calculateDateRange = useCallback(() => {
    const now = new Date();
    const y = now.getFullYear();
    const m = now.getMonth(); // 0-indexed
    const d = now.getDate();

    const formatDateStr = (dateObj) => {
      const year = dateObj.getFullYear();
      const month = String(dateObj.getMonth() + 1).padStart(2, '0');
      const day = String(dateObj.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    };

    switch (periodFilter) {
      case 'today': {
        const todayStr = formatDateStr(now);
        return { start: todayStr, end: todayStr, label: 'Hari Ini' };
      }
      case 'this_week': {
        const dayOfWeek = now.getDay() || 7; // 1 = Monday
        const monday = new Date(now);
        monday.setDate(now.getDate() - dayOfWeek + 1);
        const sunday = new Date(monday);
        sunday.setDate(monday.getDate() + 6);
        return { start: formatDateStr(monday), end: formatDateStr(sunday), label: 'Minggu Ini' };
      }
      case 'this_month': {
        const start = formatDateStr(new Date(y, m, 1));
        const end = formatDateStr(new Date(y, m + 1, 0));
        return { start, end, label: 'Bulan Ini' };
      }
      case 'last_month': {
        const start = formatDateStr(new Date(y, m - 1, 1));
        const end = formatDateStr(new Date(y, m, 0));
        return { start, end, label: 'Bulan Lalu' };
      }
      case 'this_quarter': {
        const qMonth = Math.floor(m / 3) * 3;
        const start = formatDateStr(new Date(y, qMonth, 1));
        const end = formatDateStr(new Date(y, qMonth + 3, 0));
        const qNum = Math.floor(m / 3) + 1;
        return { start, end, label: `Kuartal ${qNum} (${y})` };
      }
      case 'this_year': {
        const start = `${y}-01-01`;
        const end = `${y}-12-31`;
        return { start, end, label: `Tahun ${y}` };
      }
      case 'last_year': {
        const prevY = y - 1;
        const start = `${prevY}-01-01`;
        const end = `${prevY}-12-31`;
        return { start, end, label: `Tahun Lalu (${prevY})` };
      }
      case 'all_time': {
        const start = '2020-01-01';
        const end = formatDateStr(now);
        return { start, end, label: 'Semua Periode' };
      }
      case 'custom': {
        const s = customStartDate || formatDateStr(new Date(y, m, 1));
        const e = customEndDate || formatDateStr(now);
        return { start: s, end: e, label: 'Kustom' };
      }
      default: {
        const start = formatDateStr(new Date(y, m, 1));
        const end = formatDateStr(new Date(y, m + 1, 0));
        return { start, end, label: 'Bulan Ini' };
      }
    }
  }, [periodFilter, customStartDate, customEndDate]);

  const dateRange = useMemo(() => calculateDateRange(), [calculateDateRange]);

  const loadReport = useCallback(async () => {
    setLoading(true);
    const { start, end } = calculateDateRange();

    try {
      if (selectedReport === 'profit_loss') {
        const res = await financeApi.getProfitAndLoss({ start_date: start, end_date: end });
        setReportData(res?.data || null);
      } else if (selectedReport === 'balance_sheet') {
        const res = await financeApi.getBalanceSheet({ as_of_date: end });
        setReportData(res?.data || null);
      } else if (selectedReport === 'journal') {
        const res = await financeApi.getJournalReport({
          start_date: start,
          end_date: end,
          search: journalSearch,
        });
        setReportData(res?.data || null);
      } else if (selectedReport === 'cash_flow') {
        const res = await financeApi.getCashFlow({ start_date: start, end_date: end });
        setReportData(res?.data || null);
      } else if (selectedReport === 'trial_balance') {
        const res = await financeApi.getTrialBalance({ start_date: start, end_date: end });
        setReportData(res?.data || null);
      } else if (selectedReport === 'general_ledger') {
        const res = await financeApi.getGeneralLedger({
          start_date: start,
          end_date: end,
          account_id: selectedLedgerAccountId,
        });
        setReportData(res?.data || null);
      } else if (selectedReport === 'expenses') {
        const res = await financeApi.getOperatingExpenses({ start_date: start, end_date: end });
        setReportData(res?.data || null);
      }
    } catch (err) {
      console.warn('Error loading report:', err.message);
      setReportData(null);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  }, [selectedReport, calculateDateRange, journalSearch, selectedLedgerAccountId, activeCompany?.id]);

  useEffect(() => {
    loadReport();
  }, [loadReport]);

  const onRefresh = () => {
    setRefreshing(true);
    loadReport();
  };

  const currentMenu = REPORT_MENUS.find((m) => m.id === selectedReport) || REPORT_MENUS[0];

  return (
    <View style={styles.container}>
      {/* 1. Category Selector (Horizontal Pills) */}
      <View style={styles.menuScrollContainer}>
        <ScrollView
          horizontal
          showsHorizontalScrollIndicator={false}
          contentContainerStyle={styles.menuScrollContent}
        >
          {REPORT_MENUS.map((menu) => {
            const isActive = selectedReport === menu.id;
            return (
              <TouchableOpacity
                key={menu.id}
                style={[
                  styles.menuPill,
                  isActive && {
                    backgroundColor: `${menu.color}25`,
                    borderColor: menu.color,
                  },
                ]}
                onPress={() => setSelectedReport(menu.id)}
                activeOpacity={0.7}
              >
                <Ionicons
                  name={menu.icon}
                  size={15}
                  color={isActive ? menu.color : colors.textSecondary}
                />
                <Text
                  style={[
                    styles.menuPillText,
                    isActive && { color: menu.color, fontWeight: '700' },
                  ]}
                >
                  {menu.label}
                </Text>
              </TouchableOpacity>
            );
          })}
        </ScrollView>
      </View>

      {/* 2. Comprehensive Period Filter Bar */}
      <View style={styles.periodSection}>
        <ScrollView
          horizontal
          showsHorizontalScrollIndicator={false}
          contentContainerStyle={styles.periodPillScroll}
        >
          {PERIOD_OPTIONS.map((opt) => {
            const isSel = periodFilter === opt.id;
            return (
              <TouchableOpacity
                key={opt.id}
                style={[styles.periodPill, isSel && styles.periodPillActive]}
                onPress={() => setPeriodFilter(opt.id)}
                activeOpacity={0.7}
              >
                <Text style={[styles.periodPillText, isSel && styles.periodPillTextActive]}>
                  {opt.label}
                </Text>
              </TouchableOpacity>
            );
          })}
        </ScrollView>

        {/* Date Active Banner with Refresh Button */}
        <View style={styles.dateActiveRow}>
          <View style={styles.dateLabelRow}>
            <Ionicons name="business-outline" size={13} color={colors.primaryLight} style={{ marginRight: 3 }} />
            <Text style={[styles.dateRangeText, { fontWeight: '700', color: colors.primaryLight, marginRight: 8 }]} numberOfLines={1}>
              {activeCompany?.name || 'Perusahaan'}
            </Text>
            <Ionicons name="calendar-outline" size={13} color={colors.textSecondary} />
            <Text style={styles.dateRangeText}>
              {' '}{dateRange.label}:{' '}
              <Text style={styles.dateHighlight}>
                {formatDateIndo(dateRange.start)} s/d {formatDateIndo(dateRange.end)}
              </Text>
            </Text>
          </View>
          <TouchableOpacity style={styles.refreshIconBtn} onPress={onRefresh}>
            <Ionicons name="refresh" size={15} color={colors.primaryLight} />
          </TouchableOpacity>
        </View>

        {/* Custom Date Input Bar if 'custom' is active */}
        {periodFilter === 'custom' && (
          <View style={styles.customDateInputRow}>
            <View style={{ flex: 1, marginRight: 6 }}>
              <Text style={styles.customInputSubLabel}>Dari (YYYY-MM-DD):</Text>
              <TextInput
                style={styles.customDateInput}
                placeholder="2026-09-01"
                placeholderTextColor={colors.textMuted}
                value={customStartDate}
                onChangeText={setCustomStartDate}
              />
            </View>
            <View style={{ flex: 1, marginLeft: 6 }}>
              <Text style={styles.customInputSubLabel}>Sampai (YYYY-MM-DD):</Text>
              <TextInput
                style={styles.customDateInput}
                placeholder="2026-10-31"
                placeholderTextColor={colors.textMuted}
                value={customEndDate}
                onChangeText={setCustomEndDate}
              />
            </View>
            <TouchableOpacity style={styles.applyCustomBtn} onPress={loadReport}>
              <Ionicons name="checkmark" size={18} color="#fff" />
            </TouchableOpacity>
          </View>
        )}
      </View>

      {/* 3. Report Content Body */}
      <ScrollView
        style={styles.bodyScroll}
        contentContainerStyle={styles.bodyContent}
        refreshControl={
          <RefreshControl
            refreshing={refreshing}
            onRefresh={onRefresh}
            tintColor={colors.primaryLight}
            colors={[colors.primary]}
          />
        }
      >
        {loading && !refreshing ? (
          <View style={styles.loadingBox}>
            <ActivityIndicator size="large" color={currentMenu.color} />
            <Text style={styles.loadingText}>Menyiapkan Laporan {currentMenu.label}...</Text>
          </View>
        ) : (
          <>
            {selectedReport === 'profit_loss' && <ProfitLossView data={reportData} />}
            {selectedReport === 'balance_sheet' && <BalanceSheetView data={reportData} />}
            {selectedReport === 'journal' && (
              <JournalView
                data={reportData}
                search={journalSearch}
                onSearchChange={setJournalSearch}
                onSearchSubmit={loadReport}
              />
            )}
            {selectedReport === 'cash_flow' && <CashFlowView data={reportData} />}
            {selectedReport === 'trial_balance' && <TrialBalanceView data={reportData} />}
            {selectedReport === 'general_ledger' && <GeneralLedgerView data={reportData} />}
            {selectedReport === 'expenses' && <OperatingExpensesView data={reportData} />}
          </>
        )}
      </ScrollView>
    </View>
  );
}

// =====================================================================
// 1. VIEW LABA RUGI (PROFIT & LOSS) - ACCURATE ACCOUNTING KEYS
// =====================================================================
function ProfitLossView({ data }) {
  const styles = useReportStyles();
  if (!data) return <EmptyReportState label="Laba Rugi" />;

  function extractNum(val) {
    if (val === null || val === undefined) return 0;
    if (typeof val === 'number') return val;
    if (typeof val === 'object') {
      if (val.total !== undefined) {
        if (typeof val.total === 'number') return val.total;
        if (typeof val.total === 'object' && val.total.total !== undefined) return Number(val.total.total) || 0;
        return Number(val.total) || 0;
      }
    }
    return Number(val) || 0;
  }

  function getItemTotal(item) {
    if (!item) return 0;
    if (item.total !== undefined) return extractNum(item.total);
    if (item.amount !== undefined) return extractNum(item.amount);
    if (item.amounts !== undefined) return extractNum(item.amounts);
    if (item.values !== undefined && item.values.total !== undefined) return extractNum(item.values.total);
    return 0;
  }

  // Lists of accounts (supporting both Indonesian & English key conventions)
  const revenueList = data.pendapatan_list || data.operating_revenue?.accounts || [];
  const cogsList = data.hpp_list || data.cogs?.accounts || [];
  const expenseList = data.beban_operasional_list || data.operating_expenses?.accounts || [];
  const otherIncomeList = data.pendapatan_lainnya_list || data.other_income?.accounts || [];
  const otherExpenseList = data.beban_lainnya_list || data.other_expenses?.accounts || [];

  // Totals
  const totalRevenue = data.total_pendapatan !== undefined
    ? extractNum(data.total_pendapatan)
    : (data.operating_revenue?.total !== undefined
        ? extractNum(data.operating_revenue.total)
        : revenueList.reduce((s, it) => s + getItemTotal(it), 0));

  const totalCogs = data.total_hpp !== undefined
    ? extractNum(data.total_hpp)
    : (data.cogs?.total !== undefined
        ? extractNum(data.cogs.total)
        : cogsList.reduce((s, it) => s + getItemTotal(it), 0));

  const grossProfit = data.laba_kotor !== undefined
    ? extractNum(data.laba_kotor)
    : (data.gross_profit !== undefined
        ? extractNum(data.gross_profit)
        : (totalRevenue - totalCogs));

  const totalExpenses = data.total_beban_operasional !== undefined
    ? extractNum(data.total_beban_operasional)
    : (data.operating_expenses?.total !== undefined
        ? extractNum(data.operating_expenses.total)
        : expenseList.reduce((s, it) => s + getItemTotal(it), 0));

  const operatingIncome = data.laba_bersih_operasional !== undefined
    ? extractNum(data.laba_bersih_operasional)
    : (data.operating_income !== undefined
        ? extractNum(data.operating_income)
        : (grossProfit - totalExpenses));

  const totalOtherIncome = data.total_pendapatan_lainnya !== undefined
    ? extractNum(data.total_pendapatan_lainnya)
    : otherIncomeList.reduce((s, it) => s + getItemTotal(it), 0);

  const totalOtherExpense = data.total_beban_lainnya !== undefined
    ? extractNum(data.total_beban_lainnya)
    : otherExpenseList.reduce((s, it) => s + getItemTotal(it), 0);

  const netProfit = data.laba_bersih !== undefined
    ? extractNum(data.laba_bersih)
    : (data.laba_setelah_pajak !== undefined
        ? extractNum(data.laba_setelah_pajak)
        : (data.net_profit_after_tax !== undefined
            ? extractNum(data.net_profit_after_tax)
            : (operatingIncome + totalOtherIncome - totalOtherExpense)));

  const isProfitable = netProfit >= 0;

  return (
    <View style={styles.reportContainer}>
      {/* Executive Net Profit Banner */}
      <View
        style={[
          styles.highlightBanner,
          {
            borderColor: isProfitable ? colors.incomeBorder : colors.expenseBorder,
            backgroundColor: isProfitable ? colors.incomeLight : colors.expenseLight,
          },
        ]}
      >
        <View style={styles.bannerHeader}>
          <Text style={styles.bannerSubtitle}>LABA / (RUGI) BERSIH SETELAH PAJAK</Text>
          <View
            style={[
              styles.statusTag,
              { backgroundColor: isProfitable ? colors.income : colors.expense },
            ]}
          >
            <Text style={styles.statusTagText}>{isProfitable ? 'SURPLUS' : 'DEFISIT'}</Text>
          </View>
        </View>
        <Text
          style={[
            styles.bannerAmount,
            { color: isProfitable ? colors.income : colors.expense },
          ]}
        >
          {formatRupiah(netProfit)}
        </Text>
      </View>

      {/* 1. Pendapatan Usaha */}
      <View style={styles.breakdownCard}>
        <Text style={[styles.cardHeaderTitle, { color: colors.income }]}>1. Pendapatan Usaha</Text>
        {revenueList.length > 0 ? (
          revenueList.map((acc, idx) => (
            <View key={idx} style={styles.accountRow}>
              <Text style={styles.accountName}>[{acc.code}] {acc.name}</Text>
              <Text style={[styles.accountVal, { color: colors.income }]}>
                {formatRupiah(getItemTotal(acc))}
              </Text>
            </View>
          ))
        ) : (
          <Text style={styles.subtleText}>Tidak ada pendapatan tercatat pada periode ini</Text>
        )}
        <View style={styles.subtotalRow}>
          <Text style={styles.subtotalLabel}>Total Pendapatan Usaha</Text>
          <Text style={[styles.subtotalVal, { color: colors.income }]}>
            {formatRupiah(totalRevenue)}
          </Text>
        </View>
      </View>

      {/* 2. HPP */}
      <View style={styles.breakdownCard}>
        <Text style={[styles.cardHeaderTitle, { color: colors.expense }]}>2. Harga Pokok Penjualan (HPP)</Text>
        {cogsList.length > 0 ? (
          cogsList.map((acc, idx) => (
            <View key={idx} style={styles.accountRow}>
              <Text style={styles.accountName}>[{acc.code}] {acc.name}</Text>
              <Text style={[styles.accountVal, { color: colors.expense }]}>
                {formatRupiah(getItemTotal(acc))}
              </Text>
            </View>
          ))
        ) : (
          <Text style={styles.subtleText}>Tidak ada HPP tercatat pada periode ini</Text>
        )}
        <View style={styles.subtotalRow}>
          <Text style={styles.subtotalLabel}>Total HPP</Text>
          <Text style={[styles.subtotalVal, { color: colors.expense }]}>
            {formatRupiah(totalCogs)}
          </Text>
        </View>
      </View>

      {/* Gross Profit KPI */}
      <View style={[styles.summaryCard, { borderColor: colors.primary }]}>
        <Text style={styles.summaryCardLabel}>LABA KOTOR (GROSS PROFIT)</Text>
        <Text style={[styles.summaryCardVal, { color: colors.primaryLight }]}>
          {formatRupiah(grossProfit)}
        </Text>
      </View>

      {/* 3. Beban Operasional */}
      <View style={styles.breakdownCard}>
        <Text style={[styles.cardHeaderTitle, { color: colors.expense }]}>3. Beban Operasional</Text>
        {expenseList.length > 0 ? (
          expenseList.map((acc, idx) => (
            <View key={idx} style={styles.accountRow}>
              <Text style={styles.accountName}>[{acc.code}] {acc.name}</Text>
              <Text style={[styles.accountVal, { color: colors.expense }]}>
                {formatRupiah(getItemTotal(acc))}
              </Text>
            </View>
          ))
        ) : (
          <Text style={styles.subtleText}>Tidak ada beban operasional tercatat</Text>
        )}
        <View style={styles.subtotalRow}>
          <Text style={styles.subtotalLabel}>Total Beban Operasional</Text>
          <Text style={[styles.subtotalVal, { color: colors.expense }]}>
            {formatRupiah(totalExpenses)}
          </Text>
        </View>
      </View>

      {/* Laba Bersih Operasional */}
      <View style={[styles.summaryCard, { borderColor: colors.surfaceBorder }]}>
        <Text style={styles.summaryCardLabel}>LABA BERSIH OPERASIONAL</Text>
        <Text style={[styles.summaryCardVal, { color: operatingIncome >= 0 ? colors.income : colors.expense }]}>
          {formatRupiah(operatingIncome)}
        </Text>
      </View>
    </View>
  );
}

// =====================================================================
// 2. VIEW NERACA KEUANGAN (BALANCE SHEET) - MATCHING BACKEND DATA KEYS
// =====================================================================
function BalanceSheetView({ data }) {
  const styles = useReportStyles();
  if (!data) return <EmptyReportState label="Neraca Keuangan" />;

  const isBalanced = data.is_balanced ?? true;
  const totalAset = data.aset?.total ?? 0;
  const totalAsetLancar = data.aset?.lancar?.total ?? 0;
  const asetLancarItems = data.aset?.lancar?.items || [];

  const totalAsetTidakLancar = data.aset?.tidak_lancar?.total ?? 0;
  const asetTetapItems = data.aset?.tidak_lancar?.tetap || [];

  const totalKewajiban = data.kewajiban?.total ?? 0;
  const kewajibanPendekItems = data.kewajiban?.jangka_pendek?.items || [];
  const kewajibanPanjangItems = data.kewajiban?.jangka_panjang?.items || [];

  const totalEkuitas = data.ekuitas?.total ?? 0;
  const modalItems = data.ekuitas?.modal?.items || [];
  const labaBerjalan = data.ekuitas?.laba_berjalan ?? 0;
  const totalPassiva = data.total_kewajiban_dan_ekuitas ?? (totalKewajiban + totalEkuitas);

  return (
    <View style={styles.reportContainer}>
      {/* Balanced Audit Banner */}
      <View
        style={[
          styles.highlightBanner,
          {
            borderColor: isBalanced ? colors.incomeBorder : colors.warning,
            backgroundColor: isBalanced ? colors.incomeLight : 'rgba(245, 158, 11, 0.1)',
          },
        ]}
      >
        <View style={styles.bannerHeader}>
          <Text style={styles.bannerSubtitle}>STATUS AUDIT NERACA</Text>
          <View
            style={[
              styles.statusTag,
              { backgroundColor: isBalanced ? colors.income : colors.warning },
            ]}
          >
            <Text style={styles.statusTagText}>{isBalanced ? 'SEIMBANG (BALANCED 🟢)' : 'ADA SELISIH ⚠️'}</Text>
          </View>
        </View>
        <View style={styles.balanceComparisonRow}>
          <View style={{ flex: 1 }}>
            <Text style={styles.subtleText}>Total Aktiva (Aset):</Text>
            <Text style={[styles.accountVal, { color: colors.asset, fontSize: 16 }]}>
              {formatRupiah(totalAset)}
            </Text>
          </View>
          <View style={{ flex: 1 }}>
            <Text style={styles.subtleText}>Total Passiva (Kewajiban + Ekuitas):</Text>
            <Text style={[styles.accountVal, { color: colors.equity, fontSize: 16 }]}>
              {formatRupiah(totalPassiva)}
            </Text>
          </View>
        </View>
      </View>

      {/* Aset Lancar */}
      <View style={styles.breakdownCard}>
        <Text style={[styles.cardHeaderTitle, { color: colors.asset }]}>Aset Lancar (Current Assets)</Text>
        {asetLancarItems.length > 0 ? (
          asetLancarItems.map((acc, idx) => (
            <View key={idx} style={styles.accountRow}>
              <Text style={styles.accountName}>[{acc.code}] {acc.name}</Text>
              <Text style={styles.accountVal}>{formatRupiah(acc.amount)}</Text>
            </View>
          ))
        ) : (
          <Text style={styles.subtleText}>Tidak ada akun aset lancar dengan saldo</Text>
        )}
        <View style={styles.subtotalRow}>
          <Text style={styles.subtotalLabel}>Total Aset Lancar</Text>
          <Text style={[styles.subtotalVal, { color: colors.asset }]}>
            {formatRupiah(totalAsetLancar)}
          </Text>
        </View>
      </View>

      {/* Aset Tetap */}
      <View style={styles.breakdownCard}>
        <Text style={[styles.cardHeaderTitle, { color: colors.asset }]}>Aset Tetap & Tidak Lancar</Text>
        {asetTetapItems.length > 0 ? (
          asetTetapItems.map((acc, idx) => (
            <View key={idx} style={styles.accountRow}>
              <Text style={styles.accountName}>[{acc.code}] {acc.name}</Text>
              <Text style={styles.accountVal}>{formatRupiah(acc.amount)}</Text>
            </View>
          ))
        ) : (
          <Text style={styles.subtleText}>Tidak ada aset tetap</Text>
        )}
        <View style={styles.subtotalRow}>
          <Text style={styles.subtotalLabel}>Total Aset Tidak Lancar</Text>
          <Text style={[styles.subtotalVal, { color: colors.asset }]}>
            {formatRupiah(totalAsetTidakLancar)}
          </Text>
        </View>
      </View>

      {/* Kewajiban (Hutang) */}
      <View style={styles.breakdownCard}>
        <Text style={[styles.cardHeaderTitle, { color: colors.liability }]}>Kewajiban (Liabilities)</Text>
        {kewajibanPendekItems.map((acc, idx) => (
          <View key={idx} style={styles.accountRow}>
            <Text style={styles.accountName}>[{acc.code}] {acc.name}</Text>
            <Text style={[styles.accountVal, { color: colors.liability }]}>{formatRupiah(acc.amount)}</Text>
          </View>
        ))}
        {kewajibanPanjangItems.map((acc, idx) => (
          <View key={`pj_${idx}`} style={styles.accountRow}>
            <Text style={styles.accountName}>[{acc.code}] {acc.name}</Text>
            <Text style={[styles.accountVal, { color: colors.liability }]}>{formatRupiah(acc.amount)}</Text>
          </View>
        ))}
        {kewajibanPendekItems.length === 0 && kewajibanPanjangItems.length === 0 && (
          <Text style={styles.subtleText}>Tidak ada kewajiban / hutang aktif</Text>
        )}
        <View style={styles.subtotalRow}>
          <Text style={styles.subtotalLabel}>Total Kewajiban</Text>
          <Text style={[styles.subtotalVal, { color: colors.liability }]}>
            {formatRupiah(totalKewajiban)}
          </Text>
        </View>
      </View>

      {/* Ekuitas (Modal) */}
      <View style={styles.breakdownCard}>
        <Text style={[styles.cardHeaderTitle, { color: colors.equity }]}>Ekuitas (Equity)</Text>
        {modalItems.map((acc, idx) => (
          <View key={idx} style={styles.accountRow}>
            <Text style={styles.accountName}>[{acc.code}] {acc.name}</Text>
            <Text style={styles.accountVal}>{formatRupiah(acc.amount)}</Text>
          </View>
        ))}
        <View style={styles.accountRow}>
          <Text style={styles.accountName}>Laba Periode Berjalan</Text>
          <Text style={[styles.accountVal, { color: labaBerjalan >= 0 ? colors.income : colors.expense }]}>
            {formatRupiah(labaBerjalan)}
          </Text>
        </View>
        <View style={styles.subtotalRow}>
          <Text style={styles.subtotalLabel}>Total Ekuitas</Text>
          <Text style={[styles.subtotalVal, { color: colors.equity }]}>
            {formatRupiah(totalEkuitas)}
          </Text>
        </View>
      </View>
    </View>
  );
}

// =====================================================================
// 3. VIEW JURNAL UMUM (GENERAL JOURNAL)
// =====================================================================
function JournalView({ data, search, onSearchChange, onSearchSubmit }) {
  const styles = useReportStyles();
  const entries = data?.entries || (Array.isArray(data) ? data : []);

  return (
    <View style={styles.reportContainer}>
      <View style={styles.searchBarBox}>
        <Ionicons name="search" size={16} color={colors.textMuted} />
        <TextInput
          style={styles.searchInput}
          placeholder="Cari nomor jurnal, akun, memo..."
          placeholderTextColor={colors.textMuted}
          value={search}
          onChangeText={onSearchChange}
          onSubmitEditing={onSearchSubmit}
        />
      </View>

      <Text style={styles.sectionHeading}>
        Total {entries.length} Entri Jurnal Tercatat (Debit: {formatRupiah(data?.total_debit || 0)})
      </Text>

      {entries.length === 0 ? (
        <EmptyReportState label="Jurnal Umum" />
      ) : (
        entries.map((entry, idx) => (
          <View key={idx} style={styles.journalEntryCard}>
            <View style={styles.journalHeaderRow}>
              <View>
                <Text style={styles.journalNum}>{entry.entry_number || entry.reference_number}</Text>
                <Text style={styles.journalDate}>
                  {entry.date} {entry.time ? `• ${entry.time}` : ''}
                </Text>
              </View>
              <View style={styles.journalTypeBadge}>
                <Text style={styles.journalTypeText}>{entry.type || 'Jurnal'}</Text>
              </View>
            </View>

            {entry.description ? (
              <Text style={styles.journalDesc}>{entry.description}</Text>
            ) : null}

            {/* Items Debit / Credit */}
            <View style={styles.journalItemsTable}>
              {entry.items?.map((item, itemIdx) => (
                <View key={itemIdx} style={styles.journalItemRow}>
                  <View style={{ flex: 1, marginRight: 8 }}>
                    <Text style={styles.jItemAccount} numberOfLines={1}>
                      [{item.account_code}] {item.account_name}
                    </Text>
                    {item.memo ? <Text style={styles.jItemMemo}>{item.memo}</Text> : null}
                  </View>
                  <View style={{ alignItems: 'flex-end' }}>
                    {Number(item.debit) > 0 ? (
                      <Text style={[styles.jDebitText, { color: colors.income }]}>
                        D: {formatRupiah(item.debit)}
                      </Text>
                    ) : null}
                    {Number(item.credit) > 0 ? (
                      <Text style={[styles.jCreditText, { color: colors.expense }]}>
                        K: {formatRupiah(item.credit)}
                      </Text>
                    ) : null}
                  </View>
                </View>
              ))}
            </View>
          </View>
        ))
      )}
    </View>
  );
}

// =====================================================================
// 4. VIEW ARUS KAS (CASH FLOW)
// =====================================================================
function CashFlowView({ data }) {
  const styles = useReportStyles();
  if (!data) return <EmptyReportState label="Arus Kas" />;

  const perubahanKas = data.perubahan_kas ?? 0;
  const kasMasuk = data.kas_masuk ?? data.aktivitas_operasional?.penerimaan_pelanggan ?? 0;
  const kasKeluar = data.kas_keluar ?? data.aktivitas_operasional?.pembayaran_pemasok ?? 0;

  return (
    <View style={styles.reportContainer}>
      <View
        style={[
          styles.highlightBanner,
          {
            borderColor: perubahanKas >= 0 ? colors.incomeBorder : colors.expenseBorder,
            backgroundColor: perubahanKas >= 0 ? colors.incomeLight : colors.expenseLight,
          },
        ]}
      >
        <Text style={styles.bannerSubtitle}>PERUBAHAN KAS BERSIH (NET CASH FLOW)</Text>
        <Text
          style={[
            styles.bannerAmount,
            { color: perubahanKas >= 0 ? colors.income : colors.expense },
          ]}
        >
          {formatRupiah(perubahanKas)}
        </Text>
      </View>

      <View style={styles.breakdownCard}>
        <Text style={styles.cardHeaderTitle}>Aktivitas Operasional (Metode Langsung)</Text>
        <View style={styles.accountRow}>
          <Text style={styles.accountName}>Penerimaan Kas (Masuk)</Text>
          <Text style={[styles.accountVal, { color: colors.income }]}>{formatRupiah(kasMasuk)}</Text>
        </View>
        <View style={styles.accountRow}>
          <Text style={styles.accountName}>Pengeluaran Kas (Keluar)</Text>
          <Text style={[styles.accountVal, { color: colors.expense }]}>-{formatRupiah(kasKeluar)}</Text>
        </View>
        <View style={styles.subtotalRow}>
          <Text style={styles.subtotalLabel}>Kenaikan / (Penurunan) Kas Bersih</Text>
          <Text
            style={[
              styles.subtotalVal,
              { color: perubahanKas >= 0 ? colors.income : colors.expense },
            ]}
          >
            {formatRupiah(perubahanKas)}
          </Text>
        </View>
      </View>
    </View>
  );
}

// =====================================================================
// 5. VIEW NERACA SALDO (TRIAL BALANCE) - MATCHING 'rows' KEY
// =====================================================================
function TrialBalanceView({ data }) {
  const styles = useReportStyles();
  const rows = data?.rows || (Array.isArray(data) ? data : []);

  if (!rows || rows.length === 0) return <EmptyReportState label="Neraca Saldo" />;

  const totalDebit = data?.total_debit ?? rows.reduce((acc, r) => acc + (r.saldo_debit || 0), 0);
  const totalCredit = data?.total_credit ?? rows.reduce((acc, r) => acc + (r.saldo_credit || 0), 0);
  const isBalanced = round2(totalDebit) === round2(totalCredit);

  function round2(num) {
    return Math.round(Number(num) * 100) / 100;
  }

  return (
    <View style={styles.reportContainer}>
      {/* Total Balance Card */}
      <View style={[styles.summaryCard, { borderColor: isBalanced ? colors.income : colors.warning }]}>
        <Text style={styles.summaryCardLabel}>
          TOTAL SALDO NERACA: {isBalanced ? 'SEIMBANG (BALANCED 🟢)' : 'SELISIH ⚠️'}
        </Text>
        <View style={styles.balanceComparisonRow}>
          <View style={{ flex: 1, alignItems: 'center' }}>
            <Text style={styles.subtleText}>Total Debit:</Text>
            <Text style={[styles.accountVal, { color: colors.income }]}>{formatRupiah(totalDebit)}</Text>
          </View>
          <View style={{ flex: 1, alignItems: 'center' }}>
            <Text style={styles.subtleText}>Total Kredit:</Text>
            <Text style={[styles.accountVal, { color: colors.expense }]}>{formatRupiah(totalCredit)}</Text>
          </View>
        </View>
      </View>

      <View style={styles.breakdownCard}>
        <Text style={styles.cardHeaderTitle}>Daftar Akun & Posisi Saldo</Text>
        {rows.map((row, idx) => (
          <View key={idx} style={styles.trialRow}>
            <View style={{ flex: 1, marginRight: 8 }}>
              <Text style={styles.accountName}>[{row.code}] {row.name}</Text>
              <Text style={styles.subtleText}>{row.category}</Text>
            </View>
            <View style={{ alignItems: 'flex-end' }}>
              {row.saldo_debit > 0 ? (
                <Text style={[styles.accountVal, { color: colors.income }]}>
                  D: {formatRupiah(row.saldo_debit)}
                </Text>
              ) : null}
              {row.saldo_credit > 0 ? (
                <Text style={[styles.accountVal, { color: colors.expense }]}>
                  K: {formatRupiah(row.saldo_credit)}
                </Text>
              ) : null}
            </View>
          </View>
        ))}
      </View>
    </View>
  );
}

// =====================================================================
// 6. VIEW BUKU BESAR (GENERAL LEDGER)
// =====================================================================
function GeneralLedgerView({ data }) {
  const styles = useReportStyles();
  const accounts = data?.accounts || [];

  if (!accounts || accounts.length === 0) {
    return <EmptyReportState label="Buku Besar" />;
  }

  return (
    <View style={styles.reportContainer}>
      {accounts.map((ledger, idx) => (
        <View key={idx} style={styles.breakdownCard}>
          <View style={styles.ledgerHeaderRow}>
            <View style={{ flex: 1 }}>
              <Text style={[styles.cardHeaderTitle, { color: colors.accentPurple }]}>
                [{ledger.account.code}] {ledger.account.name}
              </Text>
              <Text style={styles.subtleText}>
                Saldo Awal: {formatRupiah(ledger.initial_balance || 0)}
              </Text>
            </View>
            <View style={{ alignItems: 'flex-end' }}>
              <Text style={styles.subtleText}>Saldo Akhir:</Text>
              <Text style={[styles.subtotalVal, { color: colors.primaryLight }]}>
                {formatRupiah(ledger.ending_balance)}
              </Text>
            </View>
          </View>

          {ledger.entries?.length === 0 ? (
            <Text style={styles.subtleText}>Tidak ada mutasi dalam periode ini</Text>
          ) : (
            ledger.entries?.map((ent, eIdx) => (
              <View key={eIdx} style={styles.ledgerItemRow}>
                <View style={{ flex: 1, marginRight: 8 }}>
                  <Text style={styles.ledgerNotes} numberOfLines={1}>
                    {ent.notes || ent.reference_number || 'Transaksi'}
                  </Text>
                  <Text style={styles.subtleText}>{ent.date}</Text>
                </View>
                <View style={{ alignItems: 'flex-end' }}>
                  <Text style={styles.accountVal}>{formatRupiah(ent.saldo)}</Text>
                  <Text style={styles.subtleText}>
                    {ent.debit > 0 ? `+D ${formatRupiah(ent.debit)}` : `-K ${formatRupiah(ent.credit)}`}
                  </Text>
                </View>
              </View>
            ))
          )}
        </View>
      ))}
    </View>
  );
}

// =====================================================================
// 7. VIEW BEBAN OPERASIONAL - MATCHING 'beban_list' & 'total_beban_operasional'
// =====================================================================
function OperatingExpensesView({ data }) {
  const styles = useReportStyles();
  const expenses = data?.beban_list || data?.expenses || [];
  const total = data?.total_beban_operasional ?? data?.total ?? expenses.reduce((acc, c) => acc + (c.total || c.amount || 0), 0);

  if (!expenses || expenses.length === 0) {
    return <EmptyReportState label="Beban Operasional" />;
  }

  return (
    <View style={styles.reportContainer}>
      <View style={[styles.summaryCard, { borderColor: colors.expense }]}>
        <Text style={styles.summaryCardLabel}>TOTAL BEBAN OPERASIONAL</Text>
        <Text style={[styles.summaryCardVal, { color: colors.expense }]}>
          {formatRupiah(total)}
        </Text>
      </View>

      <View style={styles.breakdownCard}>
        <Text style={styles.cardHeaderTitle}>Rincian Pos Biaya & Kontribusi</Text>
        {expenses.map((item, idx) => {
          const amt = item.total ?? item.amount ?? 0;
          const pct = total > 0 ? Math.round((amt / total) * 100) : 0;
          return (
            <View key={idx} style={{ marginBottom: 14 }}>
              <View style={styles.accountRow}>
                <Text style={styles.accountName}>[{item.code}] {item.name}</Text>
                <Text style={[styles.accountVal, { color: colors.expense }]}>
                  {formatRupiah(amt)} ({pct}%)
                </Text>
              </View>
              {/* Progress bar visual */}
              <View style={styles.progressBarBg}>
                <View
                  style={[
                    styles.progressBarFill,
                    { width: `${Math.min(100, Math.max(2, pct))}%`, backgroundColor: colors.expense },
                  ]}
                />
              </View>
            </View>
          );
        })}
      </View>
    </View>
  );
}

function EmptyReportState({ label }) {
  const styles = useReportStyles();
  return (
    <View style={styles.emptyContainer}>
      <Ionicons name="document-text-outline" size={44} color={colors.textMuted} />
      <Text style={styles.emptyTitle}>Belum Ada Data {label}</Text>
      <Text style={styles.emptySubtitle}>
        Data laporan pada periode ini belum memiliki mutasi transaksi. Coba pilih periode lain atau catat transaksi terlebih dahulu.
      </Text>
    </View>
  );
}

const getStyles = (colors, isDark) =>
  StyleSheet.create({
    container: {
    flex: 1,
    backgroundColor: colors.background,
  },
  menuScrollContainer: {
    backgroundColor: colors.surface,
    borderBottomWidth: 1,
    borderBottomColor: colors.surfaceBorder,
    paddingVertical: 10,
  },
  menuScrollContent: {
    paddingHorizontal: 14,
    gap: 8,
  },
  menuPill: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    paddingHorizontal: 12,
    paddingVertical: 7,
    borderRadius: 20,
    backgroundColor: colors.surfaceHighlight,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  menuPillText: {
    fontSize: 12,
    color: colors.textSecondary,
    fontWeight: '500',
  },
  periodSection: {
    backgroundColor: colors.surfaceCard,
    borderBottomWidth: 1,
    borderBottomColor: colors.surfaceBorder,
    paddingVertical: 8,
  },
  periodPillScroll: {
    paddingHorizontal: 14,
    gap: 6,
  },
  periodPill: {
    paddingHorizontal: 10,
    paddingVertical: 5,
    borderRadius: 8,
    backgroundColor: colors.surface,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  periodPillActive: {
    backgroundColor: colors.primary,
    borderColor: colors.primary,
  },
  periodPillText: {
    fontSize: 11,
    fontWeight: '600',
    color: colors.textMuted,
  },
  periodPillTextActive: {
    color: '#fff',
    fontWeight: '700',
  },
  dateActiveRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 14,
    paddingTop: 8,
  },
  dateLabelRow: {
    flexDirection: 'row',
    alignItems: 'center',
    flexWrap: 'wrap',
    gap: 4,
    flex: 1,
  },
  dateRangeText: {
    fontSize: 11,
    color: colors.textSecondary,
  },
  dateHighlight: {
    color: colors.textPrimary,
    fontWeight: '700',
  },
  refreshIconBtn: {
    padding: 6,
    borderRadius: 8,
    backgroundColor: colors.surfaceHighlight,
  },
  customDateInputRow: {
    flexDirection: 'row',
    alignItems: 'flex-end',
    paddingHorizontal: 14,
    paddingTop: 8,
  },
  customInputSubLabel: {
    fontSize: 10,
    color: colors.textMuted,
    marginBottom: 4,
  },
  customDateInput: {
    backgroundColor: colors.inputBg,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: colors.inputBorder,
    color: colors.textPrimary,
    fontSize: 12,
    paddingHorizontal: 8,
    paddingVertical: 6,
  },
  applyCustomBtn: {
    backgroundColor: colors.primary,
    borderRadius: 8,
    padding: 8,
    marginLeft: 6,
    marginBottom: 1,
  },
  bodyScroll: {
    flex: 1,
  },
  bodyContent: {
    padding: 14,
    paddingBottom: 110,
  },
  loadingBox: {
    padding: 40,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 12,
  },
  loadingText: {
    fontSize: 13,
    color: colors.textSecondary,
  },
  reportContainer: {
    gap: 12,
  },
  highlightBanner: {
    padding: 16,
    borderRadius: 16,
    borderWidth: 1,
  },
  bannerHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 6,
  },
  bannerSubtitle: {
    fontSize: 11,
    fontWeight: '700',
    color: colors.textSecondary,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
  },
  statusTag: {
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: 6,
  },
  statusTagText: {
    fontSize: 10,
    fontWeight: '800',
    color: '#fff',
  },
  bannerAmount: {
    fontSize: 28,
    fontWeight: '800',
    letterSpacing: -0.5,
  },
  breakdownCard: {
    backgroundColor: colors.surfaceCard,
    borderRadius: 14,
    padding: 14,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  cardHeaderTitle: {
    fontSize: 13,
    fontWeight: '700',
    color: colors.textPrimary,
    marginBottom: 10,
    textTransform: 'uppercase',
    letterSpacing: 0.4,
  },
  accountRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 6,
    borderBottomWidth: 1,
    borderBottomColor: 'rgba(255,255,255,0.04)',
  },
  accountName: {
    fontSize: 13,
    color: colors.textPrimary,
    flex: 1,
    marginRight: 8,
  },
  accountVal: {
    fontSize: 13,
    fontWeight: '600',
    color: colors.textPrimary,
  },
  subtotalRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingTop: 10,
    marginTop: 6,
    borderTopWidth: 1,
    borderTopColor: colors.surfaceBorder,
  },
  subtotalLabel: {
    fontSize: 13,
    fontWeight: '700',
    color: colors.textSecondary,
  },
  subtotalVal: {
    fontSize: 14,
    fontWeight: '800',
  },
  summaryCard: {
    backgroundColor: colors.surfaceCard,
    padding: 14,
    borderRadius: 14,
    borderWidth: 1,
    alignItems: 'center',
  },
  summaryCardLabel: {
    fontSize: 11,
    fontWeight: '700',
    color: colors.textMuted,
    letterSpacing: 0.5,
  },
  summaryCardVal: {
    fontSize: 22,
    fontWeight: '800',
    marginTop: 4,
  },
  subtleText: {
    fontSize: 11,
    color: colors.textMuted,
    marginTop: 2,
  },
  balanceComparisonRow: {
    flexDirection: 'row',
    marginTop: 10,
  },
  searchBarBox: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.surfaceCard,
    borderRadius: 10,
    paddingHorizontal: 10,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    marginBottom: 8,
    gap: 8,
  },
  searchInput: {
    flex: 1,
    color: colors.textPrimary,
    fontSize: 13,
    paddingVertical: 8,
  },
  sectionHeading: {
    fontSize: 12,
    fontWeight: '600',
    color: colors.textSecondary,
    marginBottom: 8,
  },
  journalEntryCard: {
    backgroundColor: colors.surfaceCard,
    borderRadius: 12,
    padding: 12,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    marginBottom: 10,
  },
  journalHeaderRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 6,
  },
  journalNum: {
    fontSize: 13,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  journalDate: {
    fontSize: 11,
    color: colors.textMuted,
  },
  journalTypeBadge: {
    backgroundColor: 'rgba(56, 189, 248, 0.15)',
    paddingHorizontal: 6,
    paddingVertical: 2,
    borderRadius: 6,
  },
  journalTypeText: {
    fontSize: 10,
    fontWeight: '700',
    color: colors.journal,
  },
  journalDesc: {
    fontSize: 12,
    color: colors.textSecondary,
    marginBottom: 8,
  },
  journalItemsTable: {
    borderTopWidth: 1,
    borderTopColor: colors.surfaceBorder,
    paddingTop: 6,
  },
  journalItemRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 4,
  },
  jItemAccount: {
    fontSize: 12,
    color: colors.textPrimary,
  },
  jItemMemo: {
    fontSize: 10,
    color: colors.textMuted,
  },
  jDebitText: {
    fontSize: 11,
    fontWeight: '700',
  },
  jCreditText: {
    fontSize: 11,
    fontWeight: '700',
  },
  ledgerHeaderRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    borderBottomWidth: 1,
    borderBottomColor: colors.surfaceBorder,
    paddingBottom: 8,
    marginBottom: 8,
  },
  ledgerItemRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 6,
    borderBottomWidth: 1,
    borderBottomColor: 'rgba(255,255,255,0.04)',
  },
  ledgerNotes: {
    fontSize: 12,
    color: colors.textPrimary,
  },
  trialRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 8,
    borderBottomWidth: 1,
    borderBottomColor: 'rgba(255,255,255,0.04)',
  },
  progressBarBg: {
    height: 5,
    backgroundColor: 'rgba(255,255,255,0.08)',
    borderRadius: 3,
    marginTop: 4,
    overflow: 'hidden',
  },
  progressBarFill: {
    height: '100%',
    borderRadius: 3,
  },
  emptyContainer: {
    alignItems: 'center',
    padding: 30,
    gap: 8,
  },
  emptyTitle: {
    fontSize: 14,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  emptySubtitle: {
    fontSize: 12,
    color: colors.textMuted,
    textAlign: 'center',
  },
});
