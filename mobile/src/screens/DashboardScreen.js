import React, { useState, useEffect, useCallback, useMemo } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  RefreshControl,
  TouchableOpacity,
  ActivityIndicator,
  Platform,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { colors } from '../theme/colors';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';
import { financeApi } from '../api/financeApi';
import StatCard from '../components/StatCard';
import TransactionItem from '../components/TransactionItem';
import TransactionDetailModal from '../components/TransactionDetailModal';
import SubscriptionModal from '../components/SubscriptionModal';
import { formatRupiah, formatDateIndo } from '../utils/formatters';

const DASHBOARD_PERIODS = [
  { id: 'this_month', label: 'Bulan Ini' },
  { id: 'last_month', label: 'Bulan Lalu' },
  { id: 'this_year', label: 'Tahun Ini' },
  { id: 'today', label: 'Hari Ini' },
  { id: 'all_time', label: 'Semua Periode' },
];

export default function DashboardScreen({ onNavigateTab, onQuickNewTransaction, onSelectReport }) {
  const auth = typeof useAuth === 'function' ? (useAuth() || {}) : {};
  const activeCompany = auth?.activeCompany || null;
  const devicePlatform = auth?.devicePlatform || (Platform.OS === 'ios' ? 'iPhone (iOS)' : 'Android');
  const { colors: c, isDark } = useTheme();
  const styles = useMemo(() => getStyles(c, isDark), [c, isDark]);
  const [periodFilter, setPeriodFilter] = useState('this_month');
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [summaryData, setSummaryData] = useState(null);
  const [recentTransactions, setRecentTransactions] = useState([]);
  const [selectedTransaction, setSelectedTransaction] = useState(null);
  const [lastSyncTime, setLastSyncTime] = useState(new Date());
  const [subModalOpen, setSubModalOpen] = useState(false);

  const calculateDateRange = useCallback(() => {
    const now = new Date();
    const y = now.getFullYear();
    const m = now.getMonth();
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
      case 'this_year': {
        const start = `${y}-01-01`;
        const end = `${y}-12-31`;
        return { start, end, label: `Tahun ${y}` };
      }
      case 'all_time': {
        const start = '2020-01-01';
        const end = formatDateStr(now);
        return { start, end, label: 'Semua Periode' };
      }
      default: {
        const start = formatDateStr(new Date(y, m, 1));
        const end = formatDateStr(new Date(y, m + 1, 0));
        return { start, end, label: 'Bulan Ini' };
      }
    }
  }, [periodFilter]);

  const dateRange = useMemo(() => calculateDateRange(), [calculateDateRange]);

  const loadDashboardData = useCallback(async () => {
    try {
      const { start, end } = calculateDateRange();
      const [sumRes, trxRes] = await Promise.all([
        financeApi.getDashboardSummary({ start_date: start, end_date: end }),
        financeApi.getTransactions({ page: 1, per_page: 5 }),
      ]);

      if (sumRes?.data) {
        setSummaryData(sumRes.data);
      }
      if (trxRes?.data?.data) {
        setRecentTransactions(trxRes.data.data);
      }
      setLastSyncTime(new Date());
    } catch (e) {
      console.warn('Failed to load dashboard data:', e.message);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  }, [calculateDateRange]);

  useEffect(() => {
    loadDashboardData();
  }, [loadDashboardData, activeCompany?.id]);

  const onRefresh = () => {
    setRefreshing(true);
    loadDashboardData();
  };

  const formatSyncTime = (d) => {
    const hh = String(d.getHours()).padStart(2, '0');
    const mm = String(d.getMinutes()).padStart(2, '0');
    const ss = String(d.getSeconds()).padStart(2, '0');
    return `${hh}:${mm}:${ss}`;
  };

  // Ratio calculation
  const totalRev = summaryData?.laba_rugi?.total_pendapatan || summaryData?.pendapatan?.total || 0;
  const totalExp = summaryData?.beban_operasional?.total || summaryData?.laba_rugi?.total_beban || 0;
  const sumBoth = totalRev + totalExp;
  const revPct = sumBoth > 0 ? Math.round((totalRev / sumBoth) * 100) : 50;
  const expPct = sumBoth > 0 ? 100 - revPct : 50;

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={
        <RefreshControl
          refreshing={refreshing}
          onRefresh={onRefresh}
          tintColor={colors.primaryLight}
          colors={[colors.primary]}
        />
      }
    >
      {/* Trial 60 Hari & Upgrade Banner */}
      {(!activeCompany?.subscription_status || activeCompany?.subscription_status === 'trial') && (
        <View style={styles.trialTopBanner}>
          <View style={styles.trialTopLeft}>
            <View style={styles.trialTopSparkle}>
              <Ionicons name="sparkles" size={13} color="#F59E0B" />
            </View>
            <View style={{ flex: 1, marginRight: 8 }}>
              <Text style={styles.trialTopTitle}>Trial 60 Hari Aktif</Text>
              <Text style={styles.trialTopSubtitle}>
                Sisa waktu: {activeCompany?.remaining_days ?? 60} hari lagi
              </Text>
            </View>
          </View>
          <TouchableOpacity
            style={styles.trialUpgradeChip}
            onPress={() => setSubModalOpen(true)}
            activeOpacity={0.8}
          >
            <Ionicons name="card" size={12} color="#FFFFFF" style={{ marginRight: 4 }} />
            <Text style={styles.trialUpgradeChipText}>Langganan</Text>
          </TouchableOpacity>
        </View>
      )}

      {/* Multi-Device Live Sync Status Banner */}
      <View style={styles.syncBanner}>
        <View style={styles.syncLeft}>
          <View style={styles.pulseDot} />
          <View style={{ flex: 1 }}>
            <View style={styles.syncTitleRow}>
              <Text style={styles.syncTitle}>Sinkronisasi Multi-Device Aktif</Text>
              <Text style={styles.deviceTagText}>• {devicePlatform}</Text>
            </View>
            <Text style={styles.syncSubtitle}>
              Update: {formatSyncTime(lastSyncTime)} • Tarik ke bawah untuk refresh dari device sebelah
            </Text>
          </View>
        </View>
        <TouchableOpacity style={styles.refreshBtn} onPress={onRefresh} activeOpacity={0.7}>
          <Ionicons name="refresh" size={15} color={colors.primaryLight} />
        </TouchableOpacity>
      </View>

      {/* 2. Dashboard Period Filter Bar (Bulan Ini, Bulan Lalu, Tahun Ini, dll) */}
      <View style={styles.periodCard}>
        <View style={styles.periodHeaderRow}>
          <View style={styles.periodTitleRow}>
            <Ionicons name="calendar" size={14} color={colors.primaryLight} />
            <Text style={styles.periodTitleText}>Periode Dashboard</Text>
          </View>
          <View style={styles.companyBadge}>
            <Ionicons name="business-outline" size={11} color={colors.primaryLight} />
            <Text style={styles.companyBadgeText} numberOfLines={1}>
              {activeCompany?.name || 'Perusahaan'}
            </Text>
          </View>
        </View>

        <ScrollView
          horizontal
          showsHorizontalScrollIndicator={false}
          contentContainerStyle={styles.periodScrollContent}
        >
          {DASHBOARD_PERIODS.map((p) => {
            const isActive = periodFilter === p.id;
            return (
              <TouchableOpacity
                key={p.id}
                style={[styles.periodPill, isActive && styles.periodPillActive]}
                onPress={() => setPeriodFilter(p.id)}
                activeOpacity={0.7}
              >
                <Text style={[styles.periodPillText, isActive && styles.periodPillTextActive]}>
                  {p.label}
                </Text>
              </TouchableOpacity>
            );
          })}
        </ScrollView>

        <View style={styles.dateBannerRow}>
          <Ionicons name="time-outline" size={12} color={colors.textSecondary} style={{ marginRight: 4 }} />
          <Text style={styles.dateBannerText}>
            Rentang:{' '}
            <Text style={styles.dateHighlight}>
              {formatDateIndo(dateRange.start)} s/d {formatDateIndo(dateRange.end)}
            </Text>
          </Text>
        </View>
      </View>

      {/* Primary Kas Balance Hero Card */}
      <View style={styles.heroKasCard}>
        <View style={styles.heroTopRow}>
          <View style={styles.heroIconBox}>
            <Ionicons name="wallet" size={22} color={colors.income} />
          </View>
          <View style={styles.heroBadge}>
            <Text style={styles.heroBadgeText}>TOTAL KAS & BANK</Text>
          </View>
        </View>

        <Text style={styles.heroKasAmount}>
          {summaryData?.kas_bank?.formatted || formatRupiah(0)}
        </Text>
        <Text style={styles.heroKasSubtitle}>
          Likuiditas Kas & Bank per {formatDateIndo(dateRange.end)}
        </Text>

        {/* Quick Action Buttons inside Hero Card - Modern Frosted Glass Pills */}
        <View style={styles.heroActionRow}>
          <TouchableOpacity
            style={[styles.heroBtn, styles.heroBtnIncome]}
            onPress={() => onQuickNewTransaction && onQuickNewTransaction('income')}
            activeOpacity={0.75}
          >
            <View style={styles.heroBtnIconChipIncome}>
              <Ionicons name="arrow-down" size={12} color={isDark ? '#34D399' : '#059669'} />
            </View>
            <Text style={styles.heroBtnTextIncome}>Kas Masuk</Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={[styles.heroBtn, styles.heroBtnExpense]}
            onPress={() => onQuickNewTransaction && onQuickNewTransaction('expense')}
            activeOpacity={0.75}
          >
            <View style={styles.heroBtnIconChipExpense}>
              <Ionicons name="arrow-up" size={12} color={isDark ? '#FB7185' : '#E11D48'} />
            </View>
            <Text style={styles.heroBtnTextExpense}>Kas Keluar</Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={[styles.heroBtn, styles.heroBtnTransfer]}
            onPress={() => onQuickNewTransaction && onQuickNewTransaction('transfer')}
            activeOpacity={0.75}
          >
            <View style={styles.heroBtnIconChipTransfer}>
              <Ionicons name="swap-horizontal" size={13} color={isDark ? '#FBBF24' : '#D97706'} />
            </View>
            <Text style={styles.heroBtnTextTransfer}>Transfer</Text>
          </TouchableOpacity>
        </View>
      </View>

      {/* Financial Performance Ratio Visualizer */}
      <View style={styles.ratioCard}>
        <View style={styles.ratioHeader}>
          <Text style={styles.ratioTitle}>Rasio Arus Finansial ({dateRange.label})</Text>
          <Text style={styles.ratioSub}>
            Pendapatan vs Beban
          </Text>
        </View>

        <View style={styles.ratioBarContainer}>
          <View style={[styles.ratioBarFill, { width: `${revPct}%`, backgroundColor: colors.income }]} />
          <View style={[styles.ratioBarFill, { width: `${expPct}%`, backgroundColor: colors.expense }]} />
        </View>

        <View style={styles.ratioLabelsRow}>
          <View style={styles.ratioLegendItem}>
            <View style={[styles.ratioDot, { backgroundColor: colors.income }]} />
            <Text style={styles.ratioLegendText}>
              Pendapatan ({revPct}%): {formatRupiah(totalRev)}
            </Text>
          </View>
          <View style={styles.ratioLegendItem}>
            <View style={[styles.ratioDot, { backgroundColor: colors.expense }]} />
            <Text style={styles.ratioLegendText}>
              Beban ({expPct}%): {formatRupiah(totalExp)}
            </Text>
          </View>
        </View>
      </View>

      {/* KPI Cards Grid */}
      <View style={styles.sectionHeaderRow}>
        <Text style={styles.sectionTitle}>Indikator Kinerja Keuangan ({dateRange.label})</Text>
      </View>

      {loading && !refreshing ? (
        <View style={styles.loadingBox}>
          <ActivityIndicator size="small" color={colors.primaryLight} />
          <Text style={styles.loadingText}>Memuat metrik...</Text>
        </View>
      ) : (
        <>
          <View style={styles.twoColumnGrid}>
            <View style={{ flex: 1 }}>
              <StatCard
                title={`Pendapatan (${dateRange.label})`}
                amountFormatted={
                  formatRupiah(summaryData?.laba_rugi?.total_pendapatan ?? summaryData?.pendapatan?.total ?? 0)
                }
                iconName="trending-up"
                accentColor={colors.income}
                badgeText="Masuk"
              />
            </View>
            <View style={{ flex: 1 }}>
              <StatCard
                title={`Beban (${dateRange.label})`}
                amountFormatted={
                  formatRupiah(
                    summaryData?.beban_operasional?.total ??
                    summaryData?.laba_rugi?.total_beban ?? 0
                  )
                }
                iconName="trending-down"
                accentColor={colors.expense}
                badgeText="Keluar"
              />
            </View>
          </View>

          {/* Laba Rugi Bersih */}
          {(() => {
            const netProfit = summaryData?.laba_rugi?.laba_bersih ?? 0;
            const isProfitable = netProfit >= 0;
            return (
              <StatCard
                title={`Laba / (Rugi) Bersih (${dateRange.label})`}
                amountFormatted={summaryData?.laba_rugi?.formatted || formatRupiah(netProfit)}
                subtitle={`Hasil operasional ${dateRange.label} setelah dikurangi seluruh beban`}
                iconName="calculator"
                accentColor={isProfitable ? colors.income : colors.expense}
                badgeText={isProfitable ? 'Surplus Operasional' : 'Defisit Operasional'}
              />
            );
          })()}

          <View style={styles.twoColumnGrid}>
            <View style={{ flex: 1 }}>
              <StatCard
                title="Total Piutang"
                amountFormatted={summaryData?.piutang?.formatted || formatRupiah(0)}
                iconName="people-outline"
                accentColor={colors.journal}
                badgeText="Tagihan"
              />
            </View>
            <View style={{ flex: 1 }}>
              <StatCard
                title="Total Hutang"
                amountFormatted={summaryData?.hutang?.formatted || formatRupiah(0)}
                iconName="alert-circle-outline"
                accentColor={colors.warning}
                badgeText="Kewajiban"
              />
            </View>
          </View>
        </>
      )}

      {/* Quick Access to Financial Reports */}
      <View style={styles.sectionHeaderRow}>
        <Text style={styles.sectionTitle}>Akses Cepat Laporan Lengkap</Text>
        <TouchableOpacity
          onPress={() => onNavigateTab && onNavigateTab('reports')}
          hitSlop={{ top: 8, bottom: 8, left: 8, right: 8 }}
        >
          <Text style={styles.seeAllText}>Semua Laporan →</Text>
        </TouchableOpacity>
      </View>

      <ScrollView horizontal showsHorizontalScrollIndicator={false} style={styles.quickReportsScroll}>
        <TouchableOpacity
          style={styles.quickReportCard}
          onPress={() => onNavigateTab && onNavigateTab('reports')}
          activeOpacity={0.7}
        >
          <View style={[styles.qrIconBox, { backgroundColor: `${colors.income}20` }]}>
            <Ionicons name="trending-up" size={18} color={colors.income} />
          </View>
          <Text style={styles.qrTitle}>Laba Rugi</Text>
          <Text style={styles.qrDesc}>P&L Statement</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.quickReportCard}
          onPress={() => onNavigateTab && onNavigateTab('reports')}
          activeOpacity={0.7}
        >
          <View style={[styles.qrIconBox, { backgroundColor: `${colors.asset}20` }]}>
            <Ionicons name="scale" size={18} color={colors.asset} />
          </View>
          <Text style={styles.qrTitle}>Neraca</Text>
          <Text style={styles.qrDesc}>Balance Sheet</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.quickReportCard}
          onPress={() => onNavigateTab && onNavigateTab('reports')}
          activeOpacity={0.7}
        >
          <View style={[styles.qrIconBox, { backgroundColor: `${colors.journal}20` }]}>
            <Ionicons name="receipt" size={18} color={colors.journal} />
          </View>
          <Text style={styles.qrTitle}>Jurnal Umum</Text>
          <Text style={styles.qrDesc}>Audit Trail</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.quickReportCard}
          onPress={() => onNavigateTab && onNavigateTab('reports')}
          activeOpacity={0.7}
        >
          <View style={[styles.qrIconBox, { backgroundColor: `${colors.transfer}20` }]}>
            <Ionicons name="cash" size={18} color={colors.transfer} />
          </View>
          <Text style={styles.qrTitle}>Arus Kas</Text>
          <Text style={styles.qrDesc}>Cash Flow</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.quickReportCard}
          onPress={() => onNavigateTab && onNavigateTab('reports')}
          activeOpacity={0.7}
        >
          <View style={[styles.qrIconBox, { backgroundColor: `${colors.accentPurple}20` }]}>
            <Ionicons name="book" size={18} color={colors.accentPurple} />
          </View>
          <Text style={styles.qrTitle}>Buku Besar</Text>
          <Text style={styles.qrDesc}>General Ledger</Text>
        </TouchableOpacity>
      </ScrollView>

      {/* Recent Transactions Section */}
      <View style={styles.sectionHeaderRow}>
        <Text style={styles.sectionTitle}>Transaksi Terbaru</Text>
        <TouchableOpacity
          onPress={() => onNavigateTab && onNavigateTab('transactions')}
          hitSlop={{ top: 8, bottom: 8, left: 8, right: 8 }}
        >
          <Text style={styles.seeAllText}>Lihat Semua →</Text>
        </TouchableOpacity>
      </View>

      {recentTransactions.length === 0 ? (
        <View style={styles.emptyCard}>
          <Ionicons name="receipt-outline" size={32} color={colors.textMuted} />
          <Text style={styles.emptyText}>Belum ada transaksi tercatat</Text>
        </View>
      ) : (
        recentTransactions.map((trx) => (
          <TransactionItem
            key={trx.id}
            item={trx}
            onPress={(item) => setSelectedTransaction(item)}
          />
        ))
      )}

      {/* Transaction Detail Modal */}
      <TransactionDetailModal
        visible={!!selectedTransaction}
        transaction={selectedTransaction}
        onClose={() => setSelectedTransaction(null)}
      />

      {/* Subscription & Gateway Modal (Midtrans / Xendit) */}
      <SubscriptionModal
        visible={subModalOpen}
        onClose={() => setSubModalOpen(false)}
        onPaymentSuccess={() => {}}
      />
    </ScrollView>
  );
}

const getStyles = (colors, isDark) =>
  StyleSheet.create({
    container: {
    flex: 1,
    backgroundColor: colors.background,
  },
  trialTopBanner: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: isDark ? 'rgba(217, 119, 6, 0.16)' : '#FFFBEB',
    borderRadius: 16,
    borderWidth: 1,
    borderColor: isDark ? 'rgba(217, 119, 6, 0.35)' : '#FDE68A',
    paddingHorizontal: 13,
    paddingVertical: 10,
    marginBottom: 10,
  },
  trialTopLeft: {
    flexDirection: 'row',
    alignItems: 'center',
    flex: 1,
  },
  trialTopSparkle: {
    width: 26,
    height: 26,
    borderRadius: 8,
    backgroundColor: isDark ? 'rgba(245, 158, 11, 0.2)' : '#FEF3C7',
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 8,
  },
  trialTopTitle: {
    fontSize: 12,
    fontWeight: '800',
    color: isDark ? '#FDE68A' : '#92400E',
  },
  trialTopSubtitle: {
    fontSize: 10.5,
    color: isDark ? 'rgba(253, 230, 138, 0.8)' : '#B45309',
    marginTop: 1,
  },
  trialUpgradeChip: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: '#4F46E5',
    borderRadius: 10,
    paddingHorizontal: 10,
    paddingVertical: 6,
    shadowColor: '#4F46E5',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.25,
    shadowRadius: 4,
    elevation: 2,
  },
  trialUpgradeChipText: {
    fontSize: 11,
    fontWeight: '800',
    color: '#FFFFFF',
  },
  content: {
    padding: 14,
    paddingBottom: 110,
  },
  syncBanner: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: isDark ? 'rgba(99, 102, 241, 0.12)' : 'rgba(99, 102, 241, 0.08)',
    borderRadius: 16,
    borderWidth: 1,
    borderColor: isDark ? 'rgba(99, 102, 241, 0.3)' : 'rgba(99, 102, 241, 0.2)',
    paddingHorizontal: 13,
    paddingVertical: 10,
    marginBottom: 14,
  },
  syncLeft: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    flex: 1,
  },
  pulseDot: {
    width: 8,
    height: 8,
    borderRadius: 4,
    backgroundColor: colors.income,
  },
  syncTitleRow: {
    flexDirection: 'row',
    alignItems: 'center',
  },
  syncTitle: {
    fontSize: 12,
    fontWeight: '700',
    color: colors.primaryLight,
  },
  deviceTagText: {
    fontSize: 11,
    color: colors.textSecondary,
    marginLeft: 4,
  },
  syncSubtitle: {
    fontSize: 10,
    color: colors.textSecondary,
    marginTop: 1,
  },
  refreshBtn: {
    padding: 6,
    borderRadius: 8,
    backgroundColor: colors.surfaceHighlight,
  },
  periodCard: {
    backgroundColor: isDark ? 'rgba(26, 37, 60, 0.88)' : 'rgba(255, 255, 255, 0.94)',
    borderRadius: 20,
    borderWidth: 1.5,
    borderColor: isDark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(255, 255, 255, 0.95)',
    padding: 14,
    marginBottom: 14,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: isDark ? 0.25 : 0.05,
    shadowRadius: 10,
    elevation: 2,
  },
  periodHeaderRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 10,
  },
  periodTitleRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  periodTitleText: {
    fontSize: 12,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  companyBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    backgroundColor: `${colors.primary}20`,
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: 6,
    borderWidth: 1,
    borderColor: `${colors.primary}40`,
  },
  companyBadgeText: {
    fontSize: 11,
    fontWeight: '600',
    color: colors.primaryLight,
    maxWidth: 150,
  },
  periodScrollContent: {
    gap: 6,
    paddingBottom: 4,
  },
  periodPill: {
    paddingHorizontal: 12,
    paddingVertical: 6,
    borderRadius: 8,
    backgroundColor: colors.surfaceHighlight,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  periodPillActive: {
    backgroundColor: `${colors.primary}30`,
    borderColor: colors.primaryLight,
  },
  periodPillText: {
    fontSize: 12,
    fontWeight: '600',
    color: colors.textSecondary,
  },
  periodPillTextActive: {
    color: colors.primaryLight,
    fontWeight: '700',
  },
  dateBannerRow: {
    flexDirection: 'row',
    alignItems: 'center',
    marginTop: 8,
    paddingTop: 8,
    borderTopWidth: 1,
    borderTopColor: 'rgba(255, 255, 255, 0.05)',
  },
  dateBannerText: {
    fontSize: 11,
    color: colors.textSecondary,
  },
  dateHighlight: {
    color: colors.textPrimary,
    fontWeight: '700',
  },
  heroKasCard: {
    backgroundColor: isDark ? 'rgba(26, 37, 60, 0.88)' : 'rgba(255, 255, 255, 0.94)',
    borderRadius: 22,
    padding: 18,
    borderWidth: 1.5,
    borderColor: isDark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(255, 255, 255, 0.95)',
    borderTopWidth: 3.5,
    borderTopColor: colors.income,
    marginBottom: 14,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 6 },
    shadowOpacity: isDark ? 0.35 : 0.08,
    shadowRadius: 14,
    elevation: 4,
  },
  heroTopRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 8,
  },
  heroIconBox: {
    width: 38,
    height: 38,
    borderRadius: 12,
    backgroundColor: isDark ? 'rgba(16, 185, 129, 0.2)' : 'rgba(16, 185, 129, 0.14)',
    borderWidth: 1,
    borderColor: isDark ? 'rgba(16, 185, 129, 0.3)' : 'rgba(16, 185, 129, 0.2)',
    alignItems: 'center',
    justifyContent: 'center',
  },
  heroBadge: {
    backgroundColor: isDark ? 'rgba(16, 185, 129, 0.18)' : 'rgba(16, 185, 129, 0.12)',
    paddingHorizontal: 9,
    paddingVertical: 3.5,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: isDark ? 'rgba(16, 185, 129, 0.3)' : 'rgba(16, 185, 129, 0.2)',
  },
  heroBadgeText: {
    fontSize: 9.5,
    fontWeight: '800',
    color: colors.income,
    letterSpacing: 0.6,
  },
  heroKasAmount: {
    fontSize: 30,
    fontWeight: '800',
    color: colors.textPrimary,
    letterSpacing: -0.5,
  },
  heroKasSubtitle: {
    fontSize: 11,
    color: colors.textMuted,
    marginTop: 4,
    marginBottom: 16,
  },
  heroActionRow: {
    flexDirection: 'row',
    gap: 8,
    marginTop: 2,
  },
  heroBtn: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 9,
    paddingHorizontal: 6,
    borderRadius: 14,
    borderWidth: 1,
    gap: 6,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: isDark ? 0.2 : 0.04,
    shadowRadius: 4,
    elevation: 1,
  },
  heroBtnIncome: {
    backgroundColor: isDark ? 'rgba(16, 185, 129, 0.14)' : '#ECFDF5',
    borderColor: isDark ? 'rgba(16, 185, 129, 0.35)' : 'rgba(16, 185, 129, 0.28)',
  },
  heroBtnIconChipIncome: {
    width: 22,
    height: 22,
    borderRadius: 11,
    backgroundColor: isDark ? 'rgba(16, 185, 129, 0.25)' : 'rgba(5, 150, 105, 0.14)',
    alignItems: 'center',
    justifyContent: 'center',
  },
  heroBtnTextIncome: {
    fontSize: 10.5,
    fontWeight: '700',
    color: isDark ? '#34D399' : '#047857',
    letterSpacing: 0.1,
  },
  heroBtnExpense: {
    backgroundColor: isDark ? 'rgba(244, 63, 94, 0.14)' : '#FFF1F2',
    borderColor: isDark ? 'rgba(244, 63, 94, 0.35)' : 'rgba(225, 29, 72, 0.28)',
  },
  heroBtnIconChipExpense: {
    width: 22,
    height: 22,
    borderRadius: 11,
    backgroundColor: isDark ? 'rgba(244, 63, 94, 0.25)' : 'rgba(225, 29, 72, 0.14)',
    alignItems: 'center',
    justifyContent: 'center',
  },
  heroBtnTextExpense: {
    fontSize: 10.5,
    fontWeight: '700',
    color: isDark ? '#FB7185' : '#BE123C',
    letterSpacing: 0.1,
  },
  heroBtnTransfer: {
    backgroundColor: isDark ? 'rgba(245, 158, 11, 0.14)' : '#FFFBEB',
    borderColor: isDark ? 'rgba(245, 158, 11, 0.35)' : 'rgba(217, 119, 6, 0.28)',
  },
  heroBtnIconChipTransfer: {
    width: 22,
    height: 22,
    borderRadius: 11,
    backgroundColor: isDark ? 'rgba(245, 158, 11, 0.25)' : 'rgba(217, 119, 6, 0.14)',
    alignItems: 'center',
    justifyContent: 'center',
  },
  heroBtnTextTransfer: {
    fontSize: 10.5,
    fontWeight: '700',
    color: isDark ? '#FBBF24' : '#B45309',
    letterSpacing: 0.1,
  },
  ratioCard: {
    backgroundColor: isDark ? 'rgba(26, 37, 60, 0.88)' : 'rgba(255, 255, 255, 0.94)',
    borderRadius: 20,
    padding: 15,
    borderWidth: 1.5,
    borderColor: isDark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(255, 255, 255, 0.95)',
    marginBottom: 14,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: isDark ? 0.25 : 0.05,
    shadowRadius: 10,
    elevation: 2,
  },
  ratioHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
  },
  ratioTitle: {
    fontSize: 12,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  ratioSub: {
    fontSize: 11,
    color: colors.textMuted,
  },
  ratioBarContainer: {
    height: 8,
    borderRadius: 4,
    flexDirection: 'row',
    overflow: 'hidden',
    backgroundColor: 'rgba(255,255,255,0.08)',
    marginBottom: 8,
  },
  ratioBarFill: {
    height: '100%',
  },
  ratioLabelsRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    flexWrap: 'wrap',
    gap: 8,
  },
  ratioLegendItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 5,
  },
  ratioDot: {
    width: 7,
    height: 7,
    borderRadius: 3.5,
  },
  ratioLegendText: {
    fontSize: 11,
    color: colors.textSecondary,
    fontWeight: '500',
  },
  sectionHeaderRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginTop: 6,
    marginBottom: 8,
  },
  sectionTitle: {
    fontSize: 13,
    fontWeight: '700',
    color: colors.textPrimary,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
  },
  seeAllText: {
    fontSize: 12,
    fontWeight: '700',
    color: colors.primaryLight,
  },
  twoColumnGrid: {
    flexDirection: 'row',
    gap: 10,
  },
  loadingBox: {
    padding: 24,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
  },
  loadingText: {
    fontSize: 12,
    color: colors.textSecondary,
  },
  quickReportsScroll: {
    marginBottom: 14,
  },
  quickReportCard: {
    backgroundColor: colors.surfaceCard,
    borderRadius: 14,
    padding: 12,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    width: 115,
    marginRight: 8,
    alignItems: 'center',
  },
  qrIconBox: {
    width: 34,
    height: 34,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 6,
  },
  qrTitle: {
    fontSize: 12,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  qrDesc: {
    fontSize: 10,
    color: colors.textMuted,
    marginTop: 1,
  },
  emptyCard: {
    backgroundColor: colors.surfaceCard,
    borderRadius: 14,
    padding: 30,
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    gap: 8,
  },
  emptyText: {
    fontSize: 13,
    color: colors.textMuted,
  },
});
