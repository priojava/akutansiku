import React from 'react';
import { View, Text, StyleSheet } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { colors } from '../theme/colors';
import { useTheme } from '../context/ThemeContext';

export default function StatCard({
  title,
  amountFormatted,
  subtitle,
  iconName = 'wallet-outline',
  accentColor = colors.primary,
  badgeText,
}) {
  const { colors: c, isDark } = useTheme();

  return (
    <View style={[
      styles.card, 
      { 
        backgroundColor: isDark ? 'rgba(26, 37, 60, 0.88)' : 'rgba(255, 255, 255, 0.94)', 
        borderColor: isDark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(255, 255, 255, 0.95)', 
        borderTopColor: accentColor 
      }
    ]}>
      <View style={styles.topRow}>
        <View style={[styles.iconWrap, { backgroundColor: `${accentColor}18` }]}>
          <Ionicons name={iconName} size={18} color={accentColor} />
        </View>
        {badgeText && (
          <View style={[styles.badge, { backgroundColor: `${accentColor}20` }]}>
            <Text style={[styles.badgeText, { color: accentColor }]}>{badgeText}</Text>
          </View>
        )}
      </View>

      <Text style={[styles.title, { color: c.textSecondary }]} numberOfLines={1}>
        {title}
      </Text>
      <Text style={[styles.amount, { color: accentColor }]} numberOfLines={1}>
        {amountFormatted}
      </Text>

      {subtitle && (
        <Text style={[styles.subtitle, { color: c.textMuted }]} numberOfLines={1}>
          {subtitle}
        </Text>
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  card: {
    backgroundColor: colors.surfaceCard,
    borderRadius: 18,
    padding: 15,
    borderWidth: 1.5,
    borderTopWidth: 3.5,
    marginBottom: 10,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.08,
    shadowRadius: 8,
    elevation: 2,
  },
  topRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
  },
  iconWrap: {
    width: 34,
    height: 34,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  badge: {
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: 6,
  },
  badgeText: {
    fontSize: 10,
    fontWeight: '800',
    letterSpacing: 0.3,
  },
  title: {
    fontSize: 12,
    fontWeight: '600',
    color: colors.textSecondary,
    marginBottom: 2,
    textTransform: 'uppercase',
    letterSpacing: 0.4,
  },
  amount: {
    fontSize: 19,
    fontWeight: '800',
    letterSpacing: -0.4,
  },
  subtitle: {
    fontSize: 11,
    color: colors.textMuted,
    marginTop: 4,
  },
});
