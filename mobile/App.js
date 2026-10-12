import React, { useState } from 'react';
import {
  StyleSheet,
  View,
  Text,
  TouchableOpacity,
  ActivityIndicator,
  Platform,
  StatusBar,
} from 'react-native';
import { SafeAreaProvider, SafeAreaView, useSafeAreaInsets } from 'react-native-safe-area-context';
import { Ionicons } from '@expo/vector-icons';
import { colors } from './src/theme/colors';
import { AuthProvider, useAuth } from './src/context/AuthContext';
import { ThemeProvider, useTheme } from './src/context/ThemeContext';
import Header from './src/components/Header';
import ServerConfigModal from './src/components/ServerConfigModal';
import LoginScreen from './src/screens/LoginScreen';
import DashboardScreen from './src/screens/DashboardScreen';
import TransactionsScreen from './src/screens/TransactionsScreen';
import NewTransactionScreen from './src/screens/NewTransactionScreen';
import ReportsScreen from './src/screens/ReportsScreen';
import SettingsScreen from './src/screens/SettingsScreen';

function MainAppShell() {
  const { token, isLoading } = useAuth();
  const { colors: themeColors, isDark } = useTheme();
  const insets = useSafeAreaInsets();
  const [activeTab, setActiveTab] = useState('dashboard'); // 'dashboard', 'transactions', 'new', 'reports', 'settings'
  const [newTrxInitialType, setNewTrxInitialType] = useState('income');
  const [showServerModal, setShowServerModal] = useState(false);

  if (isLoading) {
    return (
      <View style={[styles.splashContainer, { backgroundColor: themeColors.background }]}>
        <StatusBar barStyle={isDark ? 'light-content' : 'dark-content'} backgroundColor={themeColors.background} />
        <View style={[styles.splashLogoCircle, { backgroundColor: themeColors.surfaceHighlight, borderColor: themeColors.surfaceBorder }]}>
          <Ionicons name="pie-chart" size={44} color={themeColors.primaryLight} />
        </View>
        <Text style={[styles.splashTitle, { color: themeColors.textPrimary }]}>Akuntansi Enterprise</Text>
        <Text style={[styles.splashSubtitle, { color: themeColors.textSecondary }]}>Memuat konfigurasi multi-device...</Text>
        <ActivityIndicator size="large" color={themeColors.primaryLight} style={{ marginTop: 20 }} />
      </View>
    );
  }

  if (!token) {
    return (
      <SafeAreaView style={[styles.rootSafeArea, { backgroundColor: themeColors.background }]} edges={['top', 'left', 'right', 'bottom']}>
        <StatusBar barStyle={isDark ? 'light-content' : 'dark-content'} backgroundColor={themeColors.background} />
        <LoginScreen />
      </SafeAreaView>
    );
  }

  const handleQuickNewTrx = (type) => {
    setNewTrxInitialType(type);
    setActiveTab('new');
  };

  // Safe bottom padding untuk menghindari tabrakan dengan 3-tombol navigasi Android (Recent, Home, Back)
  const safeBottomPadding = Math.max(insets.bottom, Platform.OS === 'ios' ? 20 : 12) + 4;

  return (
    <SafeAreaView style={[styles.rootSafeArea, { backgroundColor: themeColors.background }]} edges={['top', 'left', 'right']}>
      <StatusBar barStyle={isDark ? 'light-content' : 'dark-content'} backgroundColor={themeColors.surface} />

      {/* Top Header */}
      <Header onOpenServerConfig={() => setShowServerModal(true)} />

      {/* Tab Screen Content */}
      <View key={isDark ? 'dark' : 'light'} style={styles.mainContent}>
        {activeTab === 'dashboard' && (
          <DashboardScreen
            onNavigateTab={(tab) => setActiveTab(tab)}
            onQuickNewTransaction={handleQuickNewTrx}
          />
        )}
        {activeTab === 'transactions' && (
          <TransactionsScreen onNavigateNew={() => setActiveTab('new')} />
        )}
        {activeTab === 'new' && (
          <NewTransactionScreen
            initialType={newTrxInitialType}
            onSuccess={() => setActiveTab('dashboard')}
          />
        )}
        {activeTab === 'reports' && <ReportsScreen />}
        {activeTab === 'settings' && <SettingsScreen />}
      </View>

      {/* Bottom Navigation Bar (5-Tabs) dengan Safe Area Padding */}
      <View
        style={[
          styles.bottomTabBar,
          {
            backgroundColor: themeColors.surface,
            borderTopColor: themeColors.surfaceBorder,
            paddingBottom: safeBottomPadding,
          },
        ]}
      >
        {/* 1. Dashboard */}
        <TouchableOpacity
          style={styles.tabBtn}
          onPress={() => setActiveTab('dashboard')}
          activeOpacity={0.7}
        >
          <Ionicons
            name={activeTab === 'dashboard' ? 'grid' : 'grid-outline'}
            size={20}
            color={activeTab === 'dashboard' ? themeColors.primaryLight : themeColors.textMuted}
          />
          <Text
            style={[
              styles.tabLabel,
              { color: activeTab === 'dashboard' ? themeColors.primaryLight : themeColors.textMuted },
              activeTab === 'dashboard' && { fontWeight: '700' },
            ]}
          >
            Dashboard
          </Text>
        </TouchableOpacity>

        {/* 2. Transaksi */}
        <TouchableOpacity
          style={styles.tabBtn}
          onPress={() => setActiveTab('transactions')}
          activeOpacity={0.7}
        >
          <Ionicons
            name={activeTab === 'transactions' ? 'receipt' : 'receipt-outline'}
            size={20}
            color={activeTab === 'transactions' ? themeColors.primaryLight : themeColors.textMuted}
          />
          <Text
            style={[
              styles.tabLabel,
              { color: activeTab === 'transactions' ? themeColors.primaryLight : themeColors.textMuted },
              activeTab === 'transactions' && { fontWeight: '700' },
            ]}
          >
            Transaksi
          </Text>
        </TouchableOpacity>

        {/* 3. Center Prominent Add Button (Catat Transaksi) */}
        <TouchableOpacity
          style={styles.tabCenterBtn}
          onPress={() => {
            setNewTrxInitialType('income');
            setActiveTab('new');
          }}
          activeOpacity={0.8}
        >
          <View style={[styles.centerAddCircle, activeTab === 'new' && styles.centerAddCircleActive]}>
            <Ionicons name="add" size={26} color="#fff" />
          </View>
          <Text
            style={[
              styles.tabLabel,
              { color: activeTab === 'new' ? themeColors.primaryLight : themeColors.textMuted, marginTop: 2 },
              activeTab === 'new' && { fontWeight: '700' },
            ]}
          >
            Catat
          </Text>
        </TouchableOpacity>

        {/* 4. Laporan Keuangan Lengkap */}
        <TouchableOpacity
          style={styles.tabBtn}
          onPress={() => setActiveTab('reports')}
          activeOpacity={0.7}
        >
          <Ionicons
            name={activeTab === 'reports' ? 'bar-chart' : 'bar-chart-outline'}
            size={20}
            color={activeTab === 'reports' ? themeColors.primaryLight : themeColors.textMuted}
          />
          <Text
            style={[
              styles.tabLabel,
              { color: activeTab === 'reports' ? themeColors.primaryLight : themeColors.textMuted },
              activeTab === 'reports' && { fontWeight: '700' },
            ]}
          >
            Laporan
          </Text>
        </TouchableOpacity>

        {/* 5. Setelan */}
        <TouchableOpacity
          style={styles.tabBtn}
          onPress={() => setActiveTab('settings')}
          activeOpacity={0.7}
        >
          <Ionicons
            name={activeTab === 'settings' ? 'settings' : 'settings-outline'}
            size={20}
            color={activeTab === 'settings' ? themeColors.primaryLight : themeColors.textMuted}
          />
          <Text
            style={[
              styles.tabLabel,
              { color: activeTab === 'settings' ? themeColors.primaryLight : themeColors.textMuted },
              activeTab === 'settings' && { fontWeight: '700' },
            ]}
          >
            Setelan
          </Text>
        </TouchableOpacity>
      </View>

      {/* Global Server Config Modal */}
      <ServerConfigModal
        visible={showServerModal}
        onClose={() => setShowServerModal(false)}
      />
    </SafeAreaView>
  );
}

export default function App() {
  return (
    <SafeAreaProvider>
      <ThemeProvider>
        <AuthProvider>
          <MainAppShell />
        </AuthProvider>
      </ThemeProvider>
    </SafeAreaProvider>
  );
}

const styles = StyleSheet.create({
  rootSafeArea: {
    flex: 1,
    backgroundColor: colors.background,
  },
  splashContainer: {
    flex: 1,
    backgroundColor: colors.background,
    alignItems: 'center',
    justifyContent: 'center',
    padding: 20,
  },
  splashLogoCircle: {
    width: 80,
    height: 80,
    borderRadius: 24,
    backgroundColor: colors.surfaceHighlight,
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
    borderColor: 'rgba(99, 102, 241, 0.3)',
    marginBottom: 16,
  },
  splashTitle: {
    fontSize: 22,
    fontWeight: '800',
    color: colors.textPrimary,
  },
  splashSubtitle: {
    fontSize: 13,
    color: colors.textSecondary,
    marginTop: 6,
  },
  mainContent: {
    flex: 1,
  },
  bottomTabBar: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-around',
    backgroundColor: colors.surface,
    borderTopWidth: 1,
    borderTopColor: colors.surfaceBorder,
    paddingTop: 8,
  },
  tabBtn: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 2,
  },
  tabCenterBtn: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
  },
  centerAddCircle: {
    width: 42,
    height: 42,
    borderRadius: 21,
    backgroundColor: colors.primary,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: -16,
    shadowColor: colors.primary,
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.45,
    shadowRadius: 8,
    elevation: 6,
  },
  centerAddCircleActive: {
    backgroundColor: colors.primaryLight,
    borderWidth: 2,
    borderColor: '#fff',
  },
  tabLabel: {
    fontSize: 10,
    fontWeight: '600',
    color: colors.textMuted,
    marginTop: 3,
  },
  tabLabelActive: {
    color: colors.primaryLight,
    fontWeight: '700',
  },
});
