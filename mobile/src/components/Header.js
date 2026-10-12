import React from 'react';
import { View, Text, StyleSheet, TouchableOpacity, Platform } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';
import { colors } from '../theme/colors';

export default function Header({ onOpenServerConfig, title, subtitle }) {
  const { activeCompany, user } = useAuth();
  const { colors: c, isDark } = useTheme();
  const isIOS = Platform.OS === 'ios';

  const companyName = title || activeCompany?.name || 'Sistem Akuntansi';
  const companyCity = subtitle || activeCompany?.city || 'Enterprise Multi-Device';

  const userInitial = user?.name ? user.name.slice(0, 1).toUpperCase() : 'A';

  return (
    <View style={[styles.container, { backgroundColor: c.surface, borderBottomColor: c.surfaceBorder }]}>
      <View style={styles.leftRow}>
        <View style={[styles.avatarWrap, { backgroundColor: c.primary }]}>
          <Text style={styles.avatarText}>{userInitial}</Text>
          <View style={[styles.activeDot, { borderColor: c.surface }]} />
        </View>

        <View style={styles.titleColumn}>
          <View style={styles.companyNameRow}>
            <Text style={[styles.companyName, { color: c.textPrimary }]} numberOfLines={1}>
              {companyName}
            </Text>
          </View>
          <Text style={[styles.subtitle, { color: c.textSecondary }]} numberOfLines={1}>
            {companyCity}
          </Text>
        </View>
      </View>

      <View style={styles.rightRow}>
        {/* Platform Badge (iPhone / Android) */}
        <View style={[styles.platformBadge, isIOS ? styles.iosBadge : styles.androidBadge]}>
          <Ionicons
            name={isIOS ? 'logo-apple' : 'logo-android'}
            size={12}
            color={isIOS ? c.iosBadge : c.androidBadge}
          />
          <Text style={[styles.platformText, isIOS ? styles.iosText : styles.androidText]}>
            {isIOS ? 'iPhone' : 'Android'}
          </Text>
        </View>

        {/* Server & Connectivity Settings Button */}
        {onOpenServerConfig && (
          <TouchableOpacity
            style={styles.serverConfigBtn}
            onPress={onOpenServerConfig}
            activeOpacity={0.7}
          >
            <Ionicons name="hardware-chip-outline" size={17} color={c.textSecondary} />
          </TouchableOpacity>
        )}
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 16,
    paddingVertical: 12,
    backgroundColor: colors.surface,
    borderBottomWidth: 1,
    borderBottomColor: colors.surfaceBorder,
  },
  leftRow: {
    flexDirection: 'row',
    alignItems: 'center',
    flex: 1,
    marginRight: 10,
  },
  avatarWrap: {
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: colors.primary,
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 10,
    position: 'relative',
    shadowColor: colors.primary,
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.3,
    shadowRadius: 4,
    elevation: 3,
  },
  avatarText: {
    color: '#fff',
    fontWeight: '800',
    fontSize: 15,
  },
  activeDot: {
    width: 9,
    height: 9,
    borderRadius: 4.5,
    backgroundColor: colors.income,
    position: 'absolute',
    bottom: -1,
    right: -1,
    borderWidth: 1.5,
    borderColor: colors.surface,
  },
  titleColumn: {
    flex: 1,
  },
  companyNameRow: {
    flexDirection: 'row',
    alignItems: 'center',
  },
  companyName: {
    fontSize: 16,
    fontWeight: '800',
    color: colors.textPrimary,
    letterSpacing: -0.3,
  },
  subtitle: {
    fontSize: 11,
    color: colors.textSecondary,
    marginTop: 1,
  },
  rightRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  platformBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: 12,
    gap: 4,
  },
  iosBadge: {
    backgroundColor: 'rgba(56, 189, 248, 0.12)',
    borderWidth: 1,
    borderColor: 'rgba(56, 189, 248, 0.25)',
  },
  androidBadge: {
    backgroundColor: 'rgba(74, 222, 128, 0.12)',
    borderWidth: 1,
    borderColor: 'rgba(74, 222, 128, 0.25)',
  },
  platformText: {
    fontSize: 11,
    fontWeight: '700',
  },
  iosText: {
    color: colors.iosBadge,
  },
  androidText: {
    color: colors.androidBadge,
  },
  serverConfigBtn: {
    width: 32,
    height: 32,
    borderRadius: 10,
    backgroundColor: colors.surfaceHighlight,
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
});
