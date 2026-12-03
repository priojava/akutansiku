import React, { useState } from 'react';
import {
  StyleSheet,
  View,
  Text,
  Image,
  TouchableOpacity,
  ActivityIndicator,
  Platform,
  StatusBar,
} from 'react-native';
import { SafeAreaProvider, SafeAreaView, useSafeAreaInsets } from 'react-native-safe-area-context';
import { Ionicons } from '@expo/vector-icons';
import * as SplashScreen from 'expo-splash-screen';
import { colors } from './src/theme/colors';
import { AuthProvider, useAuth } from './src/context/AuthContext';
import { ThemeProvider, useTheme } from './src/context/ThemeContext';
import Header from './src/components/Header';
import LoginScreen from './src/screens/LoginScreen';
import DashboardScreen from './src/screens/DashboardScreen';
import TransactionsScreen from './src/screens/TransactionsScreen';
import NewTransactionScreen from './src/screens/NewTransactionScreen';
import ReportsScreen from './src/screens/ReportsScreen';
import SettingsScreen from './src/screens/SettingsScreen';

// Cegah splash screen bawaan menutup sebelum app siap
SplashScreen.preventAutoHideAsync().catch(() => {});

function MainAppShell() {
  const { token, isLoading } = useAuth();
  const { colors: themeColors, isDark } = useTheme();
  const insets = useSafeAreaInsets();
  const [activeTab, setActiveTab] = useState('dashboard'); // 'dashboard', 'transactions', 'new', 'reports', 'settings'
  const [newTrxInitialType, setNewTrxInitialType] = useState('income');

  React.useEffect(() => {
    if (!isLoading) {
      SplashScreen.hideAsync().catch(() => {});
    }
  }, [isLoading]);

  if (isLoading) {
    return (
      <View style={[styles.splashContainer, { backgroundColor: themeColors.background }]}>
        <StatusBar barStyle={isDark ? 'light-content' : 'dark-content'} backgroundColor={themeColors.background} />
        <View style={[styles.splashLogoCircle, { backgroundColor: isDark ? 'rgba(26, 37, 60, 0.85)' : '#FFFFFF', borderColor: isDark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(226, 232, 240, 0.9)' }]}>
          <Image
            source={require('./assets/icon.png')}
            style={styles.splashLogoImage}
            resizeMode="contain"
          />
        </View>
        <Text style={[styles.splashTitle, { color: themeColors.textPrimary }]}>Akuntansiku Cloud</Text>
        <Text style={[styles.splashSubtitle, { color: themeColors.textSecondary }]}>Memuat konfigurasi multi-device...</Text>
        <ActivityIndicator size="small" color={themeColors.primaryLight} style={{ marginTop: 24 }} />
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
      <Header />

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

      {/* Floating Glass Bottom Navigation Bar (Menu Gantung) */}
      <View
        style={[
          styles.bottomTabBar,
          {
            backgroundColor: isDark ? 'rgba(20, 29, 47, 0.92)' : 'rgba(255, 255, 255, 0.94)',
            borderColor: isDark ? 'rgba(255, 255, 255, 0.14)' : 'rgba(255, 255, 255, 0.95)',
            bottom: Math.max(insets.bottom, Platform.OS === 'ios' ? 16 : 14),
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
            size={19}
            color={activeTab === 'dashboard' ? themeColors.primaryLight : themeColors.textMuted}
          />
          <Text
            style={[
              styles.tabLabel,
              { color: activeTab === 'dashboard' ? themeColors.primaryLight : themeColors.textMuted },
              activeTab === 'dashboard' && styles.tabLabelActive,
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
            size={19}
            color={activeTab === 'transactions' ? themeColors.primaryLight : themeColors.textMuted}
          />
          <Text
            style={[
              styles.tabLabel,
              { color: activeTab === 'transactions' ? themeColors.primaryLight : themeColors.textMuted },
              activeTab === 'transactions' && styles.tabLabelActive,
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
          <View style={[styles.centerAddCircle, { borderColor: isDark ? '#141D2F' : '#FFFFFF' }, activeTab === 'new' && styles.centerAddCircleActive]}>
            <Ionicons name="add" size={24} color="#fff" />
          </View>
          <Text
            style={[
              styles.tabLabel,
              { color: activeTab === 'new' ? themeColors.primaryLight : themeColors.textMuted, marginTop: 1 },
              activeTab === 'new' && styles.tabLabelActive,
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
            size={19}
            color={activeTab === 'reports' ? themeColors.primaryLight : themeColors.textMuted}
          />
          <Text
            style={[
              styles.tabLabel,
              { color: activeTab === 'reports' ? themeColors.primaryLight : themeColors.textMuted },
              activeTab === 'reports' && styles.tabLabelActive,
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
            size={19}
            color={activeTab === 'settings' ? themeColors.primaryLight : themeColors.textMuted}
          />
          <Text
            style={[
              styles.tabLabel,
              { color: activeTab === 'settings' ? themeColors.primaryLight : themeColors.textMuted },
              activeTab === 'settings' && styles.tabLabelActive,
            ]}
          >
            Setelan
          </Text>
        </TouchableOpacity>
      </View>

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
    width: 96,
    height: 96,
    borderRadius: 28,
    backgroundColor: colors.surfaceHighlight,
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1.5,
    borderColor: 'rgba(99, 102, 241, 0.3)',
    marginBottom: 18,
    shadowColor: colors.primary,
    shadowOffset: { width: 0, height: 8 },
    shadowOpacity: 0.25,
    shadowRadius: 16,
    elevation: 8,
    overflow: 'hidden',
  },
  splashLogoImage: {
    width: 78,
    height: 78,
    borderRadius: 20,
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
    position: 'absolute',
    left: 14,
    right: 14,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-around',
    borderRadius: 24,
    borderWidth: 1.5,
    paddingVertical: 7,
    paddingHorizontal: 4,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 8 },
    shadowOpacity: 0.16,
    shadowRadius: 18,
    elevation: 12,
  },
  tabBtn: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 3,
  },
  tabCenterBtn: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
  },
  centerAddCircle: {
    width: 44,
    height: 44,
    borderRadius: 22,
    backgroundColor: colors.primary,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: -22,
    shadowColor: colors.primary,
    shadowOffset: { width: 0, height: 6 },
    shadowOpacity: 0.45,
    shadowRadius: 10,
    elevation: 8,
    borderWidth: 3,
    borderColor: '#fff',
  },
  centerAddCircleActive: {
    backgroundColor: colors.primaryLight,
    borderWidth: 3,
    borderColor: '#fff',
  },
  tabLabel: {
    fontSize: 9.5,
    fontWeight: '600',
    color: colors.textMuted,
    marginTop: 2,
  },
  tabLabelActive: {
    color: colors.primaryLight,
    fontWeight: '700',
  },
});
