import React, { useState, useMemo } from 'react';
import {
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
  ScrollView,
  Alert,
  Platform,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';
import SubscriptionModal from '../components/SubscriptionModal';

export default function SettingsScreen() {
  const { user, activeCompany, accessibleCompanies, switchCompany, apiUrl, logout, devicePlatform } =
    useAuth();
  const { isDark, colors: c, setTheme } = useTheme();
  const [subModalOpen, setSubModalOpen] = useState(false);
  const isIOS = Platform.OS === 'ios';

  const styles = useMemo(() => getStyles(c, isDark), [c, isDark]);

  const handleLogout = () => {
    Alert.alert(
      'Konfirmasi Keluar',
      `Apakah Anda yakin ingin logout dari perangkat ${devicePlatform} ini? Sesi di perangkat lain tidak akan terpengaruh.`,
      [
        { text: 'Batal', style: 'cancel' },
        { text: 'Ya, Keluar', style: 'destructive', onPress: () => logout() },
      ]
    );
  };

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      {/* Profile Card */}
      <View style={styles.profileCard}>
        <View style={styles.avatarCircle}>
          <Text style={styles.avatarInitials}>
            {user?.name ? user.name.slice(0, 2).toUpperCase() : 'US'}
          </Text>
        </View>
        <View style={styles.profileInfo}>
          <Text style={styles.userName}>{user?.name || 'Pengguna'}</Text>
          <Text style={styles.userEmail}>{user?.email || '-'}</Text>
          <View style={styles.roleBadge}>
            <Text style={styles.roleText}>
              {user?.is_superadmin ? 'Super Administrator' : 'Administrator Perusahaan'}
            </Text>
          </View>
        </View>
      </View>

      {/* Active Device Info (iPhone / Android) */}
      <Text style={styles.sectionTitle}>Status Perangkat Ini</Text>
      <View style={styles.card}>
        <View style={styles.deviceRow}>
          <View
            style={[
              styles.deviceIconBox,
              { backgroundColor: isIOS ? 'rgba(14, 165, 233, 0.15)' : 'rgba(34, 197, 94, 0.15)' },
            ]}
          >
            <Ionicons
              name={isIOS ? 'logo-apple' : 'logo-android'}
              size={24}
              color={isIOS ? c.iosBadge : c.androidBadge}
            />
          </View>
          <View style={{ flex: 1 }}>
            <Text style={styles.deviceLabel}>Perangkat Terdaftar</Text>
            <Text style={styles.deviceName}>{devicePlatform}</Text>
          </View>
          <View style={styles.onlineBadge}>
            <View style={styles.greenDot} />
            <Text style={styles.onlineText}>Online</Text>
          </View>
        </View>

        <View style={styles.divider} />

        <Text style={styles.multiDeviceDesc}>
          💡 <Text style={{ fontWeight: '700' }}>Sinkronisasi 2 Perangkat:</Text> Aplikasi ini
          terhubung ke database pusat. Setiap kali Anda mencatat kas masuk atau beban di{' '}
          {devicePlatform}, data langsung tersinkronisasi dan dapat dilihat seketika di perangkat
          lainnya (iPhone maupun Android).
        </Text>
      </View>

      {/* Active Company & Branches */}
      <Text style={styles.sectionTitle}>Perusahaan / Entitas Aktif</Text>
      <View style={styles.card}>
        <View style={styles.companyHeader}>
          <Ionicons name="business" size={20} color={c.primaryLight} />
          <View style={{ flex: 1, marginLeft: 10 }}>
            <Text style={styles.companyName}>{activeCompany?.name || 'Perusahaan'}</Text>
            <Text style={styles.companyCity}>
              Kota: {activeCompany?.city || '-'} • Paket: {activeCompany?.plan_type || 'Enterprise'}
            </Text>
          </View>
        </View>

        {accessibleCompanies && accessibleCompanies.length > 1 && (
          <View style={{ marginTop: 12 }}>
            <Text style={styles.subLabel}>Pindah Cabang / Perusahaan:</Text>
            {accessibleCompanies.map((comp) => (
              <TouchableOpacity
                key={comp.id}
                style={[
                  styles.branchItem,
                  activeCompany?.id === comp.id && styles.branchItemActive,
                ]}
                onPress={() => switchCompany(comp)}
              >
                <Text
                  style={[
                    styles.branchText,
                    activeCompany?.id === comp.id && styles.branchTextActive,
                  ]}
                >
                  {comp.name} ({comp.city || 'Pusat'})
                </Text>
                {activeCompany?.id === comp.id && (
                  <Ionicons name="checkmark-circle" size={18} color={c.primaryLight} />
                )}
              </TouchableOpacity>
            ))}
          </View>
        )}
      </View>

      {/* Subscription & Billing Status (Trial 60 Hari / Pro Enterprise) */}
      <Text style={styles.sectionTitle}>Status Langganan & Lisensi</Text>
      <View style={styles.card}>
        <View style={styles.subCardRow}>
          <View style={[styles.subIconBox, { backgroundColor: isDark ? 'rgba(99, 102, 241, 0.15)' : '#EEF2FF' }]}>
            <Ionicons name="sparkles" size={22} color="#6366F1" />
          </View>
          <View style={{ flex: 1, marginLeft: 12 }}>
            <View style={{ flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between' }}>
              <Text style={styles.subPlanTitle}>
                {activeCompany?.subscription_plan === 'standard' ? 'Paket Standard' : 'Pro Enterprise'}
              </Text>
              <View style={[styles.subBadge, { backgroundColor: activeCompany?.subscription_status === 'trial' ? 'rgba(245, 158, 11, 0.15)' : 'rgba(16, 185, 129, 0.15)' }]}>
                <Text style={[styles.subBadgeText, { color: activeCompany?.subscription_status === 'trial' ? '#D97706' : '#10B981' }]}>
                  {activeCompany?.subscription_status === 'trial' ? 'TRIAL 60 HARI' : 'AKTIF'}
                </Text>
              </View>
            </View>
            <Text style={styles.subExpiryText}>
              Sisa Waktu: <Text style={{ fontWeight: '800', color: c.textPrimary }}>{activeCompany?.remaining_days ?? 60} Hari</Text>
              {activeCompany?.subscription_expires_at ? ` (s/d ${activeCompany.subscription_expires_at})` : ''}
            </Text>
          </View>
        </View>

        <TouchableOpacity
          style={styles.upgradeBtn}
          onPress={() => setSubModalOpen(true)}
          activeOpacity={0.8}
        >
          <Ionicons name="card" size={16} color="#FFFFFF" style={{ marginRight: 6 }} />
          <Text style={styles.upgradeBtnText}>Langganan via Midtrans / Xendit</Text>
          <Ionicons name="chevron-forward" size={14} color="#FFFFFF" style={{ marginLeft: 4 }} />
        </TouchableOpacity>
      </View>

      {/* Subscription Modal Dialog */}
      <SubscriptionModal
        visible={subModalOpen}
        onClose={() => setSubModalOpen(false)}
        onPaymentSuccess={() => {}}
      />

      {/* Server & API Settings (Konfigurasi via .env) */}
      {/* <Text style={styles.sectionTitle}>Koneksi Server API</Text>
      <View style={styles.card}>
        <View style={styles.serverRow}>
          <Ionicons name="server-outline" size={20} color={c.primaryLight} />
          <View style={{ flex: 1, marginLeft: 10 }}>
            <Text style={styles.serverUrlText} numberOfLines={1}>
              {apiUrl}
            </Text>
            <Text style={styles.serverHint}>Laravel Sanctum REST API v1 (Otomatis dari .env)</Text>
          </View>
          <View style={styles.onlineBadge}>
            <View style={styles.greenDot} />
            <Text style={styles.onlineText}>Aktif</Text>
          </View>
        </View>
      </View> */}

      {/* Theme Appearance (Dark vs Light) */}
      <Text style={styles.sectionTitle}>Tema Tampilan Aplikasi</Text>
      <View style={styles.card}>
        <View style={styles.themeOptionsRow}>
          <TouchableOpacity
            style={[styles.themeOptionBtn, isDark && styles.themeOptionBtnActive]}
            onPress={() => setTheme('dark')}
            activeOpacity={0.7}
          >
            <View style={[styles.themeIconCircle, isDark && styles.themeIconCircleActive]}>
              <Ionicons name="moon" size={20} color={isDark ? c.primaryLight : c.textMuted} />
            </View>
            <Text style={[styles.themeOptionTitle, isDark && styles.themeOptionTitleActive]}>
              Tema Gelap
            </Text>
            <Text style={styles.themeOptionDesc}>Sleek Dark Mode</Text>
            {isDark && (
              <View style={styles.themeCheckBadge}>
                <Ionicons name="checkmark-circle" size={16} color={c.primaryLight} />
              </View>
            )}
          </TouchableOpacity>

          <TouchableOpacity
            style={[styles.themeOptionBtn, !isDark && styles.themeOptionBtnActive]}
            onPress={() => setTheme('light')}
            activeOpacity={0.7}
          >
            <View style={[styles.themeIconCircle, !isDark && styles.themeIconCircleActive]}>
              <Ionicons name="sunny" size={20} color={!isDark ? c.primary : c.textMuted} />
            </View>
            <Text style={[styles.themeOptionTitle, !isDark && styles.themeOptionTitleActive]}>
              Tema Terang
            </Text>
            <Text style={styles.themeOptionDesc}>Default (Modern Clean)</Text>
            {!isDark && (
              <View style={styles.themeCheckBadge}>
                <Ionicons name="checkmark-circle" size={16} color={c.primary} />
              </View>
            )}
          </TouchableOpacity>
        </View>
      </View>

      {/* Logout Button */}
      <TouchableOpacity style={styles.logoutBtn} onPress={handleLogout} activeOpacity={0.8}>
        <Ionicons name="log-out-outline" size={20} color={c.danger} />
        <Text style={styles.logoutBtnText}>Keluar dari Perangkat Ini</Text>
      </TouchableOpacity>

      <Text style={styles.versionText}>
        Sistem Akuntansi Enterprise Mobile v1.0 • React Native
      </Text>
    </ScrollView>
  );
}

const getStyles = (colors, isDark) =>
  StyleSheet.create({
    container: {
      flex: 1,
      backgroundColor: colors.background,
    },
    content: {
      padding: 16,
      paddingBottom: 110,
    },
    profileCard: {
      flexDirection: 'row',
      alignItems: 'center',
      backgroundColor: colors.surfaceCard,
      borderRadius: 18,
      padding: 18,
      borderWidth: 1,
      borderColor: colors.surfaceBorder,
      marginBottom: 20,
    },
    avatarCircle: {
      width: 52,
      height: 52,
      borderRadius: 26,
      backgroundColor: colors.primary,
      alignItems: 'center',
      justifyContent: 'center',
      marginRight: 14,
    },
    avatarInitials: {
      fontSize: 18,
      fontWeight: '800',
      color: '#fff',
    },
    profileInfo: {
      flex: 1,
    },
    userName: {
      fontSize: 16,
      fontWeight: '700',
      color: colors.textPrimary,
    },
    userEmail: {
      fontSize: 12,
      color: colors.textSecondary,
      marginTop: 2,
    },
    roleBadge: {
      alignSelf: 'flex-start',
      backgroundColor: 'rgba(99, 102, 241, 0.15)',
      paddingHorizontal: 8,
      paddingVertical: 3,
      borderRadius: 6,
      marginTop: 6,
    },
    roleText: {
      fontSize: 10,
      fontWeight: '700',
      color: colors.primaryLight,
    },
    sectionTitle: {
      fontSize: 14,
      fontWeight: '700',
      color: colors.textPrimary,
      marginBottom: 8,
      marginTop: 6,
      textTransform: 'uppercase',
      letterSpacing: 0.5,
    },
    card: {
      backgroundColor: colors.surfaceCard,
      borderRadius: 16,
      padding: 16,
      borderWidth: 1,
      borderColor: colors.surfaceBorder,
      marginBottom: 18,
    },
    deviceRow: {
      flexDirection: 'row',
      alignItems: 'center',
      gap: 12,
    },
    deviceIconBox: {
      width: 44,
      height: 44,
      borderRadius: 12,
      alignItems: 'center',
      justifyContent: 'center',
    },
    deviceLabel: {
      fontSize: 11,
      color: colors.textMuted,
    },
    deviceName: {
      fontSize: 15,
      fontWeight: '700',
      color: colors.textPrimary,
    },
    onlineBadge: {
      flexDirection: 'row',
      alignItems: 'center',
      gap: 5,
      backgroundColor: 'rgba(34, 197, 94, 0.1)',
      paddingHorizontal: 8,
      paddingVertical: 4,
      borderRadius: 10,
    },
    greenDot: {
      width: 6,
      height: 6,
      borderRadius: 3,
      backgroundColor: colors.income,
    },
    onlineText: {
      fontSize: 11,
      fontWeight: '600',
      color: colors.income,
    },
    divider: {
      height: 1,
      backgroundColor: colors.surfaceBorder,
      marginVertical: 12,
    },
    multiDeviceDesc: {
      fontSize: 12,
      color: colors.textSecondary,
      lineHeight: 18,
    },
    companyHeader: {
      flexDirection: 'row',
      alignItems: 'center',
    },
    companyName: {
      fontSize: 15,
      fontWeight: '700',
      color: colors.textPrimary,
    },
    companyCity: {
      fontSize: 12,
      color: colors.textSecondary,
      marginTop: 2,
    },
    subLabel: {
      fontSize: 11,
      color: colors.textMuted,
      marginBottom: 6,
      fontWeight: '600',
    },
    branchItem: {
      flexDirection: 'row',
      justifyContent: 'space-between',
      alignItems: 'center',
      padding: 10,
      backgroundColor: colors.surface,
      borderRadius: 8,
      borderWidth: 1,
      borderColor: colors.surfaceBorder,
      marginBottom: 6,
    },
    branchItemActive: {
      borderColor: colors.primary,
      backgroundColor: 'rgba(99, 102, 241, 0.1)',
    },
    branchText: {
      fontSize: 13,
      color: colors.textSecondary,
    },
    branchTextActive: {
      color: colors.primaryLight,
      fontWeight: '600',
    },
    subCardRow: {
      flexDirection: 'row',
      alignItems: 'center',
      marginBottom: 12,
    },
    subIconBox: {
      width: 44,
      height: 44,
      borderRadius: 14,
      alignItems: 'center',
      justifyContent: 'center',
    },
    subPlanTitle: {
      fontSize: 14,
      fontWeight: '800',
      color: colors.textPrimary,
    },
    subBadge: {
      borderRadius: 6,
      paddingHorizontal: 7,
      paddingVertical: 2,
    },
    subBadgeText: {
      fontSize: 9,
      fontWeight: '800',
      letterSpacing: 0.3,
    },
    subExpiryText: {
      fontSize: 11,
      color: colors.textSecondary,
      marginTop: 3,
    },
    upgradeBtn: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'center',
      backgroundColor: '#4F46E5',
      borderRadius: 12,
      paddingVertical: 11,
      paddingHorizontal: 14,
      shadowColor: '#4F46E5',
      shadowOffset: { width: 0, height: 3 },
      shadowOpacity: 0.25,
      shadowRadius: 6,
      elevation: 3,
    },
    upgradeBtnText: {
      fontSize: 12,
      fontWeight: '800',
      color: '#FFFFFF',
    },
    serverRow: {
      flexDirection: 'row',
      alignItems: 'center',
      marginBottom: 12,
    },
    serverUrlText: {
      fontSize: 13,
      fontWeight: '600',
      color: colors.textPrimary,
    },
    serverHint: {
      fontSize: 11,
      color: colors.textMuted,
      marginTop: 2,
    },
    changeServerBtn: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'center',
      gap: 6,
      paddingVertical: 10,
      borderRadius: 10,
      backgroundColor: 'rgba(99, 102, 241, 0.1)',
      borderWidth: 1,
      borderColor: 'rgba(99, 102, 241, 0.25)',
    },
    changeServerBtnText: {
      fontSize: 12,
      fontWeight: '600',
      color: colors.primaryLight,
    },
    themeOptionsRow: {
      flexDirection: 'row',
      gap: 12,
    },
    themeOptionBtn: {
      flex: 1,
      padding: 14,
      borderRadius: 14,
      backgroundColor: colors.surfaceHighlight,
      borderWidth: 1.5,
      borderColor: colors.surfaceBorder,
      alignItems: 'center',
      position: 'relative',
    },
    themeOptionBtnActive: {
      borderColor: colors.primary,
      backgroundColor: 'rgba(99, 102, 241, 0.12)',
    },
    themeIconCircle: {
      width: 44,
      height: 44,
      borderRadius: 22,
      backgroundColor: colors.surface,
      alignItems: 'center',
      justifyContent: 'center',
      marginBottom: 8,
      borderWidth: 1,
      borderColor: colors.surfaceBorder,
    },
    themeIconCircleActive: {
      borderColor: colors.primary,
    },
    themeOptionTitle: {
      fontSize: 13,
      fontWeight: '700',
      color: colors.textPrimary,
      marginBottom: 2,
    },
    themeOptionTitleActive: {
      color: colors.primaryLight,
    },
    themeOptionDesc: {
      fontSize: 10,
      color: colors.textMuted,
      textAlign: 'center',
    },
    themeCheckBadge: {
      position: 'absolute',
      top: 8,
      right: 8,
    },
    logoutBtn: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'center',
      gap: 8,
      paddingVertical: 14,
      borderRadius: 14,
      backgroundColor: 'rgba(239, 68, 68, 0.1)',
      borderWidth: 1,
      borderColor: 'rgba(239, 68, 68, 0.3)',
      marginTop: 6,
      marginBottom: 16,
    },
    logoutBtnText: {
      fontSize: 14,
      fontWeight: '700',
      color: colors.danger,
    },
    versionText: {
      textAlign: 'center',
      fontSize: 11,
      color: colors.textMuted,
    },
  });
