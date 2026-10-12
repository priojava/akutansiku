import React from 'react';
import { View, Text, StyleSheet, TouchableOpacity } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { colors } from '../theme/colors';
import { useTheme } from '../context/ThemeContext';
import { formatRupiah, formatDateIndo } from '../utils/formatters';

export default function TransactionItem({ item, onPress }) {
  const { colors: c } = useTheme();
  const isIncome = item.type === 'income';
  const isExpense = item.type === 'expense';
  const isTransfer = item.type === 'transfer';

  let typeColor = c.journal;
  let typeIcon = 'document-text-outline';
  let typeLabel = 'Jurnal';

  if (isIncome) {
    typeColor = c.income;
    typeIcon = 'arrow-down-circle';
    typeLabel = 'Pemasukan';
  } else if (isExpense) {
    typeColor = c.expense;
    typeIcon = 'arrow-up-circle';
    typeLabel = 'Pengeluaran';
  } else if (isTransfer) {
    typeColor = c.transfer;
    typeIcon = 'swap-horizontal';
    typeLabel = 'Transfer';
  }

  const contactName = item.contact?.name || null;
  const description = item.notes || (isIncome ? 'Penerimaan Kas' : isExpense ? 'Pengeluaran Kas' : 'Transaksi');
  const amountPrefix = isIncome ? '+' : isExpense ? '-' : '';

  return (
    <TouchableOpacity
      style={[styles.card, { backgroundColor: c.surfaceCard, borderColor: c.surfaceBorder }]}
      onPress={() => onPress && onPress(item)}
      activeOpacity={0.7}
    >
      <View style={[styles.iconBox, { backgroundColor: `${typeColor}15` }]}>
        <Ionicons name={typeIcon} size={22} color={typeColor} />
      </View>

      <View style={styles.content}>
        <View style={styles.topLine}>
          <Text style={[styles.description, { color: c.textPrimary }]} numberOfLines={1}>
            {description}
          </Text>
          <Text style={[styles.amount, { color: typeColor }]}>
            {amountPrefix}{formatRupiah(item.amount)}
          </Text>
        </View>

        <View style={styles.bottomLine}>
          <View style={styles.metaRow}>
            <Text style={[styles.metaText, { color: c.textMuted }]}>{formatDateIndo(item.date)}</Text>
            {contactName && (
              <>
                <Text style={[styles.bullet, { color: c.textMuted }]}>•</Text>
                <Text style={[styles.contactText, { color: c.textSecondary }]} numberOfLines={1}>
                  {contactName}
                </Text>
              </>
            )}
          </View>

          <View style={[styles.badge, { backgroundColor: `${typeColor}15` }]}>
            <Text style={[styles.badgeText, { color: typeColor }]}>{typeLabel}</Text>
          </View>
        </View>
      </View>
    </TouchableOpacity>
  );
}

const styles = StyleSheet.create({
  card: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.surfaceCard,
    borderRadius: 14,
    padding: 14,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    marginBottom: 10,
  },
  iconBox: {
    width: 44,
    height: 44,
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 12,
  },
  content: {
    flex: 1,
  },
  topLine: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 4,
  },
  description: {
    fontSize: 14,
    fontWeight: '600',
    color: colors.textPrimary,
    flex: 1,
    marginRight: 8,
  },
  amount: {
    fontSize: 14,
    fontWeight: '700',
  },
  bottomLine: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  metaRow: {
    flexDirection: 'row',
    alignItems: 'center',
    flex: 1,
  },
  metaText: {
    fontSize: 12,
    color: colors.textMuted,
  },
  bullet: {
    color: colors.textMuted,
    marginHorizontal: 5,
    fontSize: 10,
  },
  contactText: {
    fontSize: 12,
    color: colors.textSecondary,
    flexShrink: 1,
  },
  badge: {
    paddingHorizontal: 7,
    paddingVertical: 2,
    borderRadius: 6,
    marginLeft: 6,
  },
  badgeText: {
    fontSize: 10,
    fontWeight: '700',
    textTransform: 'uppercase',
  },
});
