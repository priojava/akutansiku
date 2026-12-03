import React from 'react';
import { View, Text, StyleSheet, TouchableOpacity } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';
import { colors } from '../theme/colors';

export default function Header({ title, subtitle }) {
  const { activeCompany, user } = useAuth();
  const { colors: c, isDark, toggleTheme } = useTheme();

  const companyName = title || activeCompany?.name || 'Sistem Akuntansi';
  const companyCity = subtitle || activeCompany?.city || 'Enterprise Multi-Device';

  const userInitial = user?.name ? user.name.slice(0, 1).toUpperCase() : 'A';

  return (
    <View style={[
      styles.container, 
      { 
        backgroundColor: isDark ? 'rgba(20, 29, 47, 0.94)' : 'rgba(255, 255, 255, 0.95)', 
        borderBottomColor: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(226, 232, 240, 0.85)' 
      }
    ]}>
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
        {/* Quick Theme Toggle (Light / Dark) */}
        <TouchableOpacity
          style={[styles.themeToggleBtn, { backgroundColor: c.surfaceHighlight, borderColor: c.surfaceBorder }]}
          onPress={toggleTheme}
          activeOpacity={0.7}
        >
          <Ionicons
            name={isDark ? 'sunny' : 'moon'}
            size={16}
            color={isDark ? '#F59E0B' : '#6366F1'}
          />
        </TouchableOpacity>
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
  themeToggleBtn: {
    width: 34,
    height: 34,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
  },
});
