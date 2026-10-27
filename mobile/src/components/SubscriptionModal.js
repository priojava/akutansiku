import React, { useState, useEffect, useMemo } from 'react';
import {
  Modal,
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
  ScrollView,
  ActivityIndicator,
  Alert,
  Linking,
  Platform,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { useTheme } from '../context/ThemeContext';
import { useAuth } from '../context/AuthContext';
import { subscriptionApi } from '../api/subscriptionApi';

export default function SubscriptionModal({ visible, onClose, onPaymentSuccess }) {
  const { isDark, colors: c } = useTheme();
  const { activeCompany } = useAuth();

  const [loading, setLoading] = useState(false);
  const [submitting, setSubmitting] = useState(false);
  const [selectedPlan, setSelectedPlan] = useState('premium'); // 'standard' | 'premium'
  const [selectedDuration, setSelectedDuration] = useState(6); // 1, 6, 12
  const [selectedGateway, setSelectedGateway] = useState('midtrans'); // 'midtrans' | 'xendit'
  const [plansData, setPlansData] = useState([]);
  const [currentSub, setCurrentSub] = useState(null);

  const styles = useMemo(() => getStyles(c, isDark), [c, isDark]);

  useEffect(() => {
    if (visible) {
      loadPlans();
    }
  }, [visible]);

  const loadPlans = async () => {
    try {
      setLoading(true);
      const res = await subscriptionApi.getSubscriptionPlans();
      if (res && res.status === 'success') {
        if (res.plans) setPlansData(res.plans);
        if (res.current_subscription) setCurrentSub(res.current_subscription);
      }
    } catch (err) {
      console.warn('Gagal memuat paket langganan:', err);
    } finally {
      setLoading(false);
    }
  };

  // Hitung total harga & diskon
  const pricing = useMemo(() => {
    const monthly = selectedPlan === 'premium' ? 150000 : 50000;
    const discountRate = selectedDuration === 12 ? 0.20 : selectedDuration === 6 ? 0.10 : 0.0;
    const subtotal = monthly * selectedDuration;
    const discountAmount = subtotal * discountRate;
    const total = subtotal - discountAmount;

    return {
      monthly,
      subtotal,
      discountRate,
      discountAmount,
      total,
      formattedTotal: 'Rp ' + total.toLocaleString('id-ID'),
      formattedMonthly: 'Rp ' + monthly.toLocaleString('id-ID'),
    };
  }, [selectedPlan, selectedDuration]);

  const handleCheckout = async () => {
    try {
      setSubmitting(true);
      const res = await subscriptionApi.renewSubscription({
        plan_name: selectedPlan,
        duration_months: selectedDuration,
        payment_method: selectedGateway,
      });

      if (res && res.payment_url) {
        Alert.alert(
          'Membuka Pembayaran',
          `Tagihan sebesar ${pricing.formattedTotal} telah disiapkan via ${selectedGateway.toUpperCase()}. Anda akan diarahkan ke halaman pembayaran resmi (QRIS / Virtual Account).`,
          [
            {
              text: 'Buka Pembayaran',
              onPress: async () => {
                try {
                  const canOpen = await Linking.canOpenURL(res.payment_url);
                  if (canOpen) {
                    await Linking.openURL(res.payment_url);
                  } else {
                    await Linking.openURL(res.payment_url);
                  }
                  if (onPaymentSuccess) onPaymentSuccess(res);
                  onClose();
                } catch (linkErr) {
                  Alert.alert('Gagal Membuka Browser', 'URL pembayaran: ' + res.payment_url);
                }
              },
            },
            {
              text: 'Nanti',
              style: 'cancel',
            },
          ]
        );
      } else {
        throw new Error(res.message || 'Gagal membuat transaksi pembayaran.');
      }
    } catch (err) {
      Alert.alert('Gagal Memproses Langganan', err.message || 'Terjadi kesalahan koneksi.');
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <Modal
      visible={visible}
      animationType="slide"
      transparent={true}
      onRequestClose={onClose}
    >
      <View style={styles.modalOverlay}>
        <View style={styles.modalCard}>
          {/* Header */}
          <View style={styles.modalHeader}>
            <View style={styles.headerLeft}>
              <View style={styles.headerIconCircle}>
                <Ionicons name="sparkles" size={18} color="#F59E0B" />
              </View>
              <View>
                <Text style={styles.modalTitle}>Upgrade & Langganan</Text>
                <Text style={styles.modalSubtitle}>
                  {activeCompany?.name || 'Bisnis Anda'} • {currentSub?.is_trial ? 'Trial 60 Hari' : 'Langganan Aktif'}
                </Text>
              </View>
            </View>
            <TouchableOpacity style={styles.closeBtn} onPress={onClose} activeOpacity={0.7}>
              <Ionicons name="close" size={20} color={c.textMuted} />
            </TouchableOpacity>
          </View>

          {loading ? (
            <View style={styles.loadingBox}>
              <ActivityIndicator size="large" color={c.primaryLight} />
              <Text style={styles.loadingText}>Memuat pilihan paket...</Text>
            </View>
          ) : (
            <ScrollView showsVerticalScrollIndicator={false} contentContainerStyle={styles.scrollContent}>
              
              {/* Info Sisa Masa Trial 60 Hari */}
              <View style={styles.trialStatusBanner}>
                <View style={styles.trialStatusLeft}>
                  <Ionicons name="time-outline" size={18} color="#D97706" />
                  <Text style={styles.trialStatusText}>
                    Masa Uji Coba: <Text style={{ fontWeight: '800' }}>{currentSub?.remaining_days ?? 60} Hari Tersisa</Text>
                  </Text>
                </View>
                <View style={styles.trialStatusBadge}>
                  <Text style={styles.trialStatusBadgeText}>60 HARI</Text>
                </View>
              </View>

              {/* 1. Pilih Paket */}
              <Text style={styles.stepTitle}>1. PILIH PAKET SISTEM</Text>
              <View style={styles.planSelectionRow}>
                {/* Paket Standard */}
                <TouchableOpacity
                  style={[styles.planCard, selectedPlan === 'standard' && styles.planCardActive]}
                  onPress={() => setSelectedPlan('standard')}
                  activeOpacity={0.8}
                >
                  <View style={styles.planRadioRow}>
                    <Text style={[styles.planName, selectedPlan === 'standard' && styles.planNameActive]}>
                      Standard
                    </Text>
                    <Ionicons
                      name={selectedPlan === 'standard' ? 'radio-button-on' : 'radio-button-off'}
                      size={18}
                      color={selectedPlan === 'standard' ? c.primaryLight : c.textMuted}
                    />
                  </View>
                  <Text style={styles.planPrice}>Rp 50.000<Text style={styles.planPricePeriod}>/bln</Text></Text>
                  <Text style={styles.planFeatureText}>• Maks 2 Cabang</Text>
                  <Text style={styles.planFeatureText}>• Kasir POS & Transaksi Harian</Text>
                  <Text style={styles.planFeatureText}>• 120 Bagan Akun & Lap. Dasar</Text>
                </TouchableOpacity>

                {/* Paket Pro Enterprise (Rekomendasi) */}
                <TouchableOpacity
                  style={[styles.planCard, selectedPlan === 'premium' && styles.planCardActive, styles.planCardPopular]}
                  onPress={() => setSelectedPlan('premium')}
                  activeOpacity={0.8}
                >
                  <View style={styles.popularBadge}>
                    <Text style={styles.popularBadgeText}>POPULER</Text>
                  </View>
                  <View style={styles.planRadioRow}>
                    <Text style={[styles.planName, selectedPlan === 'premium' && styles.planNameActive]}>
                      Pro Enterprise
                    </Text>
                    <Ionicons
                      name={selectedPlan === 'premium' ? 'radio-button-on' : 'radio-button-off'}
                      size={18}
                      color={selectedPlan === 'premium' ? '#6366F1' : c.textMuted}
                    />
                  </View>
                  <Text style={styles.planPrice}>Rp 150.000<Text style={styles.planPricePeriod}>/bln</Text></Text>
                  <Text style={styles.planFeatureText}>• Unlimited Cabang (Banyak Outlet)</Text>
                  <Text style={styles.planFeatureText}>• AI Natural Language Journaling</Text>
                  <Text style={styles.planFeatureText}>• Modul Pajak DJP & Tutup Buku</Text>
                  <Text style={styles.planFeatureText}>• Multi-User (Owner, Akuntan, Kasir)</Text>
                </TouchableOpacity>
              </View>

              {/* 2. Pilih Durasi Langganan */}
              <Text style={styles.stepTitle}>2. PILIH DURASI WAKTU</Text>
              <View style={styles.durationRow}>
                <TouchableOpacity
                  style={[styles.durationChip, selectedDuration === 1 && styles.durationChipActive]}
                  onPress={() => setSelectedDuration(1)}
                  activeOpacity={0.7}
                >
                  <Text style={[styles.durationChipText, selectedDuration === 1 && styles.durationChipTextActive]}>
                    1 Bulan
                  </Text>
                </TouchableOpacity>

                <TouchableOpacity
                  style={[styles.durationChip, selectedDuration === 6 && styles.durationChipActive]}
                  onPress={() => setSelectedDuration(6)}
                  activeOpacity={0.7}
                >
                  <View style={styles.durationDiscountTag}>
                    <Text style={styles.durationDiscountText}>HEMAT 10%</Text>
                  </View>
                  <Text style={[styles.durationChipText, selectedDuration === 6 && styles.durationChipTextActive]}>
                    6 Bulan
                  </Text>
                </TouchableOpacity>

                <TouchableOpacity
                  style={[styles.durationChip, selectedDuration === 12 && styles.durationChipActive]}
                  onPress={() => setSelectedDuration(12)}
                  activeOpacity={0.7}
                >
                  <View style={[styles.durationDiscountTag, { backgroundColor: '#10B981' }]}>
                    <Text style={styles.durationDiscountText}>HEMAT 20%</Text>
                  </View>
                  <Text style={[styles.durationChipText, selectedDuration === 12 && styles.durationChipTextActive]}>
                    12 Bulan
                  </Text>
                </TouchableOpacity>
              </View>

              {/* 3. Pilih Saluran Pembayaran (Midtrans vs Xendit) */}
              <Text style={styles.stepTitle}>3. METODE PEMBAYARAN GATEWAY</Text>
              
              {/* Midtrans */}
              <TouchableOpacity
                style={[styles.gatewayCard, selectedGateway === 'midtrans' && styles.gatewayCardActive]}
                onPress={() => setSelectedGateway('midtrans')}
                activeOpacity={0.8}
              >
                <View style={styles.gatewayRadio}>
                  <Ionicons
                    name={selectedGateway === 'midtrans' ? 'radio-button-on' : 'radio-button-off'}
                    size={18}
                    color={selectedGateway === 'midtrans' ? '#3B82F6' : c.textMuted}
                  />
                </View>
                <View style={{ flex: 1 }}>
                  <View style={styles.gatewayTitleRow}>
                    <Text style={styles.gatewayTitle}>Midtrans Payment Gateway</Text>
                    <View style={styles.gatewayBadge}>
                      <Text style={styles.gatewayBadgeText}>OTOMATIS</Text>
                    </View>
                  </View>
                  <Text style={styles.gatewaySubtitle}>
                    QRIS, GoPay, ShopeePay, Virtual Account & Kartu Kredit
                  </Text>
                </View>
              </TouchableOpacity>

              {/* Xendit */}
              <TouchableOpacity
                style={[styles.gatewayCard, selectedGateway === 'xendit' && styles.gatewayCardActive]}
                onPress={() => setSelectedGateway('xendit')}
                activeOpacity={0.8}
              >
                <View style={styles.gatewayRadio}>
                  <Ionicons
                    name={selectedGateway === 'xendit' ? 'radio-button-on' : 'radio-button-off'}
                    size={18}
                    color={selectedGateway === 'xendit' ? '#10B981' : c.textMuted}
                  />
                </View>
                <View style={{ flex: 1 }}>
                  <View style={styles.gatewayTitleRow}>
                    <Text style={styles.gatewayTitle}>Xendit Invoice</Text>
                    <View style={[styles.gatewayBadge, { backgroundColor: 'rgba(16, 185, 129, 0.15)', borderColor: 'rgba(16, 185, 129, 0.3)' }]}>
                      <Text style={[styles.gatewayBadgeText, { color: '#10B981' }]}>INSTAN</Text>
                    </View>
                  </View>
                  <Text style={styles.gatewaySubtitle}>
                    Virtual Account Multi-Bank (BCA, Mandiri, BNI, BRI), QRIS & e-Wallet
                  </Text>
                </View>
              </TouchableOpacity>

              {/* Ringkasan Total Tagihan */}
              <View style={styles.summaryCard}>
                <View style={styles.summaryRow}>
                  <Text style={styles.summaryLabel}>Paket Dipilih:</Text>
                  <Text style={styles.summaryValue}>
                    {selectedPlan === 'premium' ? 'Pro Enterprise' : 'Standard'} ({selectedDuration} Bulan)
                  </Text>
                </View>
                {pricing.discountAmount > 0 && (
                  <View style={styles.summaryRow}>
                    <Text style={styles.summaryLabel}>Diskon Hemat ({pricing.discountRate * 100}%):</Text>
                    <Text style={[styles.summaryValue, { color: '#10B981' }]}>
                      - Rp {pricing.discountAmount.toLocaleString('id-ID')}
                    </Text>
                  </View>
                )}
                <View style={styles.summaryDivider} />
                <View style={styles.summaryRow}>
                  <Text style={styles.summaryTotalLabel}>Total Pembayaran:</Text>
                  <Text style={styles.summaryTotalValue}>{pricing.formattedTotal}</Text>
                </View>
              </View>

              {/* Tombol Eksekusi Bayar Sekarang */}
              <TouchableOpacity
                style={[styles.paySubmitBtn, submitting && styles.paySubmitBtnDisabled]}
                onPress={handleCheckout}
                disabled={submitting}
                activeOpacity={0.8}
              >
                {submitting ? (
                  <ActivityIndicator color="#FFFFFF" size="small" />
                ) : (
                  <>
                    <Ionicons name="card" size={18} color="#FFFFFF" style={{ marginRight: 8 }} />
                    <Text style={styles.paySubmitBtnText}>
                      Bayar Sekarang via {selectedGateway === 'midtrans' ? 'Midtrans' : 'Xendit'}
                    </Text>
                  </>
                )}
              </TouchableOpacity>

              <Text style={styles.securePaymentNotice}>
                🔒 Transaksi dilindungi enkripsi SSL 256-bit resmi Payment Gateway berlisensi Bank Indonesia.
              </Text>
            </ScrollView>
          )}
        </View>
      </View>
    </Modal>
  );
}

function getStyles(c, isDark) {
  return StyleSheet.create({
    modalOverlay: {
      flex: 1,
      backgroundColor: 'rgba(0, 0, 0, 0.65)',
      justifyContent: 'flex-end',
    },
    modalCard: {
      backgroundColor: isDark ? '#0F172A' : '#FFFFFF',
      borderTopLeftRadius: 28,
      borderTopRightRadius: 28,
      maxHeight: '90%',
      paddingBottom: Platform.OS === 'ios' ? 36 : 24,
      borderTopWidth: 1,
      borderColor: isDark ? 'rgba(255, 255, 255, 0.1)' : 'rgba(226, 232, 240, 0.9)',
    },
    modalHeader: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'space-between',
      paddingHorizontal: 20,
      paddingTop: 20,
      paddingBottom: 16,
      borderBottomWidth: 1,
      borderBottomColor: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(226, 232, 240, 0.8)',
    },
    headerLeft: {
      flexDirection: 'row',
      alignItems: 'center',
      flex: 1,
    },
    headerIconCircle: {
      width: 36,
      height: 36,
      borderRadius: 12,
      backgroundColor: isDark ? 'rgba(245, 158, 11, 0.18)' : '#FEF3C7',
      alignItems: 'center',
      justifyContent: 'center',
      marginRight: 12,
    },
    modalTitle: {
      fontSize: 16,
      fontWeight: '800',
      color: c.textPrimary,
      letterSpacing: -0.3,
    },
    modalSubtitle: {
      fontSize: 11,
      color: c.textSecondary,
      marginTop: 2,
    },
    closeBtn: {
      width: 32,
      height: 32,
      borderRadius: 16,
      backgroundColor: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.05)',
      alignItems: 'center',
      justifyContent: 'center',
    },
    loadingBox: {
      padding: 40,
      alignItems: 'center',
      justifyContent: 'center',
    },
    loadingText: {
      marginTop: 12,
      fontSize: 12,
      color: c.textSecondary,
    },
    scrollContent: {
      paddingHorizontal: 20,
      paddingTop: 16,
      paddingBottom: 20,
    },
    trialStatusBanner: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'space-between',
      backgroundColor: isDark ? 'rgba(217, 119, 6, 0.15)' : '#FFFBEB',
      borderWidth: 1,
      borderColor: isDark ? 'rgba(217, 119, 6, 0.3)' : '#FDE68A',
      borderRadius: 14,
      paddingHorizontal: 14,
      paddingVertical: 10,
      marginBottom: 16,
    },
    trialStatusLeft: {
      flexDirection: 'row',
      alignItems: 'center',
      flex: 1,
    },
    trialStatusText: {
      fontSize: 12,
      color: isDark ? '#FDE68A' : '#92400E',
      marginLeft: 8,
    },
    trialStatusBadge: {
      backgroundColor: '#F59E0B',
      borderRadius: 6,
      paddingHorizontal: 8,
      paddingVertical: 3,
    },
    trialStatusBadgeText: {
      fontSize: 10,
      fontWeight: '800',
      color: '#FFFFFF',
    },
    stepTitle: {
      fontSize: 11,
      fontWeight: '800',
      letterSpacing: 0.5,
      color: c.textSecondary,
      marginTop: 6,
      marginBottom: 10,
      textTransform: 'uppercase',
    },
    planSelectionRow: {
      flexDirection: 'row',
      gap: 10,
      marginBottom: 16,
    },
    planCard: {
      flex: 1,
      borderRadius: 16,
      padding: 12,
      backgroundColor: isDark ? 'rgba(26, 37, 60, 0.6)' : '#F8FAFC',
      borderWidth: 1.5,
      borderColor: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(226, 232, 240, 0.9)',
      position: 'relative',
    },
    planCardActive: {
      borderColor: '#6366F1',
      backgroundColor: isDark ? 'rgba(99, 102, 241, 0.12)' : '#EEF2FF',
    },
    planCardPopular: {
      borderColor: '#6366F1',
    },
    popularBadge: {
      position: 'absolute',
      top: -10,
      right: 12,
      backgroundColor: '#6366F1',
      borderRadius: 6,
      paddingHorizontal: 6,
      paddingVertical: 2,
    },
    popularBadgeText: {
      fontSize: 8.5,
      fontWeight: '800',
      color: '#FFFFFF',
    },
    planRadioRow: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'space-between',
      marginBottom: 6,
    },
    planName: {
      fontSize: 13,
      fontWeight: '700',
      color: c.textPrimary,
    },
    planNameActive: {
      color: '#6366F1',
    },
    planPrice: {
      fontSize: 16,
      fontWeight: '800',
      color: c.textPrimary,
      marginBottom: 8,
    },
    planPricePeriod: {
      fontSize: 11,
      fontWeight: '500',
      color: c.textSecondary,
    },
    planFeatureText: {
      fontSize: 10,
      color: c.textSecondary,
      marginBottom: 3,
      lineHeight: 14,
    },
    durationRow: {
      flexDirection: 'row',
      gap: 8,
      marginBottom: 16,
    },
    durationChip: {
      flex: 1,
      borderRadius: 12,
      paddingVertical: 10,
      paddingHorizontal: 8,
      alignItems: 'center',
      justifyContent: 'center',
      backgroundColor: isDark ? 'rgba(26, 37, 60, 0.6)' : '#F8FAFC',
      borderWidth: 1.5,
      borderColor: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(226, 232, 240, 0.9)',
      position: 'relative',
    },
    durationChipActive: {
      borderColor: '#3B82F6',
      backgroundColor: isDark ? 'rgba(59, 130, 246, 0.15)' : '#EFF6FF',
    },
    durationChipText: {
      fontSize: 12,
      fontWeight: '700',
      color: c.textSecondary,
    },
    durationChipTextActive: {
      color: '#3B82F6',
      fontWeight: '800',
    },
    durationDiscountTag: {
      position: 'absolute',
      top: -8,
      backgroundColor: '#F59E0B',
      borderRadius: 6,
      paddingHorizontal: 5,
      paddingVertical: 1,
    },
    durationDiscountText: {
      fontSize: 7.5,
      fontWeight: '800',
      color: '#FFFFFF',
    },
    gatewayCard: {
      flexDirection: 'row',
      alignItems: 'center',
      padding: 14,
      borderRadius: 16,
      backgroundColor: isDark ? 'rgba(26, 37, 60, 0.6)' : '#F8FAFC',
      borderWidth: 1.5,
      borderColor: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(226, 232, 240, 0.9)',
      marginBottom: 10,
    },
    gatewayCardActive: {
      borderColor: '#3B82F6',
      backgroundColor: isDark ? 'rgba(59, 130, 246, 0.12)' : '#EFF6FF',
    },
    gatewayRadio: {
      marginRight: 12,
    },
    gatewayTitleRow: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'space-between',
      marginBottom: 2,
    },
    gatewayTitle: {
      fontSize: 13,
      fontWeight: '700',
      color: c.textPrimary,
    },
    gatewayBadge: {
      backgroundColor: 'rgba(59, 130, 246, 0.15)',
      borderColor: 'rgba(59, 130, 246, 0.3)',
      borderWidth: 1,
      borderRadius: 6,
      paddingHorizontal: 6,
      paddingVertical: 1.5,
    },
    gatewayBadgeText: {
      fontSize: 8.5,
      fontWeight: '800',
      color: '#3B82F6',
    },
    gatewaySubtitle: {
      fontSize: 10.5,
      color: c.textSecondary,
      lineHeight: 14,
    },
    summaryCard: {
      backgroundColor: isDark ? 'rgba(15, 23, 42, 0.9)' : '#F1F5F9',
      borderRadius: 16,
      padding: 14,
      marginTop: 8,
      marginBottom: 16,
      borderWidth: 1,
      borderColor: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(226, 232, 240, 0.8)',
    },
    summaryRow: {
      flexDirection: 'row',
      justifyContent: 'space-between',
      alignItems: 'center',
      marginVertical: 3,
    },
    summaryLabel: {
      fontSize: 11.5,
      color: c.textSecondary,
    },
    summaryValue: {
      fontSize: 11.5,
      fontWeight: '700',
      color: c.textPrimary,
    },
    summaryDivider: {
      height: 1,
      backgroundColor: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(203, 213, 225, 0.8)',
      marginVertical: 8,
    },
    summaryTotalLabel: {
      fontSize: 13,
      fontWeight: '800',
      color: c.textPrimary,
    },
    summaryTotalValue: {
      fontSize: 16,
      fontWeight: '900',
      color: '#3B82F6',
    },
    paySubmitBtn: {
      backgroundColor: '#2563EB',
      borderRadius: 16,
      paddingVertical: 15,
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'center',
      shadowColor: '#2563EB',
      shadowOffset: { width: 0, height: 4 },
      shadowOpacity: 0.35,
      shadowRadius: 8,
      elevation: 4,
    },
    paySubmitBtnDisabled: {
      opacity: 0.6,
    },
    paySubmitBtnText: {
      fontSize: 14,
      fontWeight: '800',
      color: '#FFFFFF',
    },
    securePaymentNotice: {
      fontSize: 9.5,
      color: c.textMuted,
      textAlign: 'center',
      marginTop: 10,
      lineHeight: 14,
    },
  });
}
