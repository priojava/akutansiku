import React from 'react';
import {
  Modal,
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
  ScrollView,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { colors } from '../theme/colors';
import { useTheme } from '../context/ThemeContext';
import { formatRupiah, formatDateIndo } from '../utils/formatters';

export default function TransactionDetailModal({ visible, transaction, onClose }) {
  const { colors: c } = useTheme();
  if (!transaction) return null;

  const isIncome = transaction.type === 'income';
  const isExpense = transaction.type === 'expense';
  const isTransfer = transaction.type === 'transfer';

  let typeColor = c.journal;
  let typeLabel = 'Jurnal Umum';

  if (isIncome) {
    typeColor = c.income;
    typeLabel = 'Pemasukan (Kas Masuk)';
  } else if (isExpense) {
    typeColor = c.expense;
    typeLabel = 'Pengeluaran (Kas Keluar)';
  } else if (isTransfer) {
    typeColor = c.transfer;
    typeLabel = 'Transfer Antar Rekening';
  }

  return (
    <Modal visible={visible} animationType="slide" transparent onRequestClose={onClose}>
      <View style={styles.overlay}>
        <View style={[styles.card, { backgroundColor: c.surface, borderColor: c.surfaceBorder }]}>
          {/* Header */}
          <View style={[styles.header, { borderBottomColor: c.surfaceBorder }]}>
            <View>
              <Text style={[styles.refNumber, { color: c.textPrimary }]}>{transaction.transaction_number || 'TRX-DETAIL'}</Text>
              <Text style={[styles.dateSub, { color: c.textSecondary }]}>
                {formatDateIndo(transaction.date)} {transaction.time ? `• ${transaction.time}` : ''}
              </Text>
            </View>
            <TouchableOpacity onPress={onClose} style={styles.closeBtn}>
              <Ionicons name="close" size={22} color={c.textSecondary} />
            </TouchableOpacity>
          </View>

          <ScrollView style={styles.body} contentContainerStyle={styles.bodyContent}>
            {/* Amount Banner */}
            <View style={[styles.amountBanner, { backgroundColor: `${typeColor}15`, borderColor: `${typeColor}35` }]}>
              <Text style={[styles.typeBadgeText, { color: typeColor }]}>{typeLabel}</Text>
              <Text style={[styles.bigAmount, { color: typeColor }]}>
                {formatRupiah(transaction.amount)}
              </Text>
            </View>

            {/* Notes Section */}
            {transaction.notes && (
              <View style={styles.section}>
                <Text style={[styles.sectionLabel, { color: c.textMuted }]}>Keterangan / Memo</Text>
                <Text style={[styles.notesText, { color: c.textPrimary }]}>{transaction.notes}</Text>
              </View>
            )}

            {/* Details Table */}
            <View style={[styles.table, { backgroundColor: c.surfaceCard, borderColor: c.surfaceBorder }]}>
              {transaction.contact && (
                <View style={[styles.tableRow, { borderBottomColor: c.surfaceBorder }]}>
                  <Text style={[styles.rowLabel, { color: c.textMuted }]}>Kontak / Entitas</Text>
                  <Text style={[styles.rowValue, { color: c.textPrimary }]}>
                    {transaction.contact.name} ({transaction.contact.type || 'Customer'})
                  </Text>
                </View>
              )}

              {transaction.debit_account && (
                <View style={[styles.tableRow, { borderBottomColor: c.surfaceBorder }]}>
                  <Text style={[styles.rowLabel, { color: c.textMuted }]}>Akun Debit (+)</Text>
                  <Text style={[styles.rowValue, { color: c.textPrimary }]} numberOfLines={2}>
                    [{transaction.debit_account.code}] {transaction.debit_account.name}
                  </Text>
                </View>
              )}

              {transaction.credit_account && (
                <View style={[styles.tableRow, { borderBottomColor: c.surfaceBorder }]}>
                  <Text style={[styles.rowLabel, { color: c.textMuted }]}>Akun Kredit (-)</Text>
                  <Text style={[styles.rowValue, { color: c.textPrimary }]} numberOfLines={2}>
                    [{transaction.credit_account.code}] {transaction.credit_account.name}
                  </Text>
                </View>
              )}

              {transaction.department && (
                <View style={styles.tableRow}>
                  <Text style={styles.rowLabel}>Departemen / Divisi</Text>
                  <Text style={styles.rowValue}>{transaction.department.name}</Text>
                </View>
              )}

              {transaction.project && (
                <View style={styles.tableRow}>
                  <Text style={styles.rowLabel}>Proyek</Text>
                  <Text style={styles.rowValue}>{transaction.project.name}</Text>
                </View>
              )}
            </View>

            {/* Multi-item Journal breakdown if exists */}
            {transaction.journal_entry?.items && transaction.journal_entry.items.length > 0 && (
              <View style={styles.section}>
                <Text style={styles.sectionLabel}>Rincian Buku Jurnal</Text>
                <View style={styles.journalBox}>
                  {transaction.journal_entry.items.map((jItem, idx) => (
                    <View key={idx} style={styles.journalItemRow}>
                      <View style={{ flex: 1 }}>
                        <Text style={styles.jAccountName}>
                          {jItem.account ? `[${jItem.account.code}] ${jItem.account.name}` : `Akun #${jItem.account_id}`}
                        </Text>
                        {jItem.memo ? <Text style={styles.jMemo}>{jItem.memo}</Text> : null}
                      </View>
                      <View style={{ alignItems: 'flex-end' }}>
                        {Number(jItem.debit) > 0 && (
                          <Text style={[styles.jDebit, { color: colors.income }]}>
                            (D) {formatRupiah(jItem.debit)}
                          </Text>
                        )}
                        {Number(jItem.credit) > 0 && (
                          <Text style={[styles.jCredit, { color: colors.expense }]}>
                            (K) {formatRupiah(jItem.credit)}
                          </Text>
                        )}
                      </View>
                    </View>
                  ))}
                </View>
              </View>
            )}
          </ScrollView>

          {/* Close button bottom */}
          <View style={styles.footer}>
            <TouchableOpacity style={styles.doneBtn} onPress={onClose}>
              <Text style={styles.doneBtnText}>Tutup</Text>
            </TouchableOpacity>
          </View>
        </View>
      </View>
    </Modal>
  );
}

const styles = StyleSheet.create({
  overlay: {
    flex: 1,
    backgroundColor: 'rgba(0,0,0,0.7)',
    justifyContent: 'flex-end',
  },
  card: {
    backgroundColor: colors.surface,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    maxHeight: '85%',
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingHorizontal: 20,
    paddingVertical: 18,
    borderBottomWidth: 1,
    borderBottomColor: colors.surfaceBorder,
  },
  refNumber: {
    fontSize: 16,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  dateSub: {
    fontSize: 12,
    color: colors.textMuted,
    marginTop: 2,
  },
  closeBtn: {
    padding: 6,
  },
  body: {
    paddingHorizontal: 20,
  },
  bodyContent: {
    paddingVertical: 16,
  },
  amountBanner: {
    padding: 16,
    borderRadius: 14,
    alignItems: 'center',
    marginBottom: 16,
    borderWidth: 1,
  },
  typeBadgeText: {
    fontSize: 12,
    fontWeight: '700',
    textTransform: 'uppercase',
    marginBottom: 4,
  },
  bigAmount: {
    fontSize: 26,
    fontWeight: '800',
  },
  section: {
    marginBottom: 16,
  },
  sectionLabel: {
    fontSize: 12,
    fontWeight: '600',
    color: colors.textMuted,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
    marginBottom: 6,
  },
  notesText: {
    fontSize: 14,
    color: colors.textPrimary,
    lineHeight: 20,
    backgroundColor: colors.surfaceCard,
    padding: 12,
    borderRadius: 10,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  table: {
    backgroundColor: colors.surfaceCard,
    borderRadius: 12,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    overflow: 'hidden',
    marginBottom: 16,
  },
  tableRow: {
    paddingHorizontal: 14,
    paddingVertical: 11,
    borderBottomWidth: 1,
    borderBottomColor: colors.surfaceBorder,
  },
  rowLabel: {
    fontSize: 11,
    color: colors.textMuted,
    marginBottom: 2,
    textTransform: 'uppercase',
  },
  rowValue: {
    fontSize: 13,
    fontWeight: '600',
    color: colors.textPrimary,
  },
  journalBox: {
    backgroundColor: colors.surfaceCard,
    borderRadius: 12,
    padding: 12,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  journalItemRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 6,
    borderBottomWidth: 1,
    borderBottomColor: 'rgba(255,255,255,0.06)',
  },
  jAccountName: {
    fontSize: 12,
    fontWeight: '600',
    color: colors.textPrimary,
  },
  jMemo: {
    fontSize: 11,
    color: colors.textMuted,
    marginTop: 2,
  },
  jDebit: {
    fontSize: 12,
    fontWeight: '700',
  },
  jCredit: {
    fontSize: 12,
    fontWeight: '700',
  },
  footer: {
    paddingHorizontal: 20,
    paddingVertical: 14,
    borderTopWidth: 1,
    borderTopColor: colors.surfaceBorder,
  },
  doneBtn: {
    backgroundColor: colors.primary,
    borderRadius: 12,
    paddingVertical: 12,
    alignItems: 'center',
  },
  doneBtnText: {
    color: '#fff',
    fontWeight: '700',
    fontSize: 15,
  },
});
