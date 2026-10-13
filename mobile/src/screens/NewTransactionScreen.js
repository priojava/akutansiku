import React, { useState, useEffect, useMemo } from 'react';
import {
  View,
  Text,
  StyleSheet,
  TextInput,
  TouchableOpacity,
  ScrollView,
  ActivityIndicator,
  Alert,
  KeyboardAvoidingView,
  Platform,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { colors } from '../theme/colors';
import { useTheme } from '../context/ThemeContext';
import { financeApi } from '../api/financeApi';
import { formatRupiah, parseRawAmount } from '../utils/formatters';
import AccountPickerModal from '../components/AccountPickerModal';
import SelectPickerModal from '../components/SelectPickerModal';

export default function NewTransactionScreen({ initialType = 'income', onSuccess }) {
  const { colors: c, isDark } = useTheme();
  const styles = useMemo(() => getStyles(c, isDark), [c, isDark]);
  // Modes: 'income', 'expense', 'transfer', 'journal' (Jurnal Majemuk)
  const [trxType, setTrxType] = useState(initialType);
  const [rawAmount, setRawAmount] = useState('');
  const [notes, setNotes] = useState('');
  const [date, setDate] = useState(new Date().toISOString().slice(0, 10));

  // Master Data
  const [loadingMaster, setLoadingMaster] = useState(true);
  const [allAccounts, setAllAccounts] = useState([]);
  const [kasAccounts, setKasAccounts] = useState([]);
  const [incomeAccounts, setIncomeAccounts] = useState([]);
  const [expenseAccounts, setExpenseAccounts] = useState([]);
  const [departments, setDepartments] = useState([]);
  const [projects, setProjects] = useState([]);
  const [contacts, setContacts] = useState([]);
  const [tags, setTags] = useState([]);
  const [taxes, setTaxes] = useState([]);

  // Selected for Simple Transactions (Income, Expense, Transfer)
  const [selectedKasAccountId, setSelectedKasAccountId] = useState(null);
  const [selectedOppositeAccountId, setSelectedOppositeAccountId] = useState(null);

  // Selected for Job Costing / Alokasi
  const [selectedDepartmentId, setSelectedDepartmentId] = useState(null);
  const [selectedProjectId, setSelectedProjectId] = useState(null);
  const [selectedContactId, setSelectedContactId] = useState(null);
  const [selectedTagId, setSelectedTagId] = useState(null);
  const [selectedTaxId, setSelectedTaxId] = useState(null);

  // Compound Journal (Jurnal Majemuk) Items State:
  // Array of { id, account_id, debit: string, credit: string, memo: string }
  const [journalItems, setJournalItems] = useState([
    { id: '1', account_id: null, debit: '', credit: '', memo: '' },
    { id: '2', account_id: null, debit: '', credit: '', memo: '' },
  ]);

  // Modal Picker States
  const [showKasModal, setShowKasModal] = useState(false);
  const [showOppositeModal, setShowOppositeModal] = useState(false);
  const [showJournalAccountModalIndex, setShowJournalAccountModalIndex] = useState(null);

  // Job Costing Modals
  const [showDeptModal, setShowDeptModal] = useState(false);
  const [showProjModal, setShowProjModal] = useState(false);
  const [showContactModal, setShowContactModal] = useState(false);
  const [showTagModal, setShowTagModal] = useState(false);
  const [showTaxModal, setShowTaxModal] = useState(false);

  // Submitting state
  const [submitting, setSubmitting] = useState(false);

  useEffect(() => {
    setTrxType(initialType);
  }, [initialType]);

  useEffect(() => {
    async function loadMaster() {
      try {
        const bundle = await financeApi.getMasterBundle();
        if (bundle?.data) {
          const b = bundle.data;
          const accounts = b.accounts || [];
          setAllAccounts(accounts);

          // Kas & Bank
          const kas = accounts.filter(
            (a) => a.category === 'Kas & Bank' || (a.code && a.code.startsWith('111'))
          );
          setKasAccounts(kas);
          if (kas.length > 0) setSelectedKasAccountId(kas[0].id);

          // Pendapatan
          const inc = accounts.filter(
            (a) =>
              (a.code && a.code.startsWith('4')) ||
              (a.category && a.category.toLowerCase().includes('pendapatan'))
          );
          setIncomeAccounts(inc);
          if (inc.length > 0) setSelectedOppositeAccountId(inc[0].id);

          // Beban
          const exp = accounts.filter(
            (a) =>
              (a.code && (a.code.startsWith('5') || a.code.startsWith('6'))) ||
              (a.category && (a.category.toLowerCase().includes('beban') || a.category.toLowerCase().includes('biaya')))
          );
          setExpenseAccounts(exp);

          // Job Costing Master Data
          setDepartments(b.departments || []);
          setProjects(b.projects || []);
          setTags(b.tags || []);
          setTaxes(b.taxes || []);

          // Merge Contacts
          const allContacts = [
            ...(b.customers || []).map((c) => ({ ...c, subtitle: 'Pelanggan / Klien' })),
            ...(b.vendors || []).map((v) => ({ ...v, subtitle: 'Vendor / Pemasok' })),
          ];
          setContacts(allContacts);
        }
      } catch (err) {
        console.warn('Failed to load master bundle:', err.message);
      } finally {
        setLoadingMaster(false);
      }
    }

    loadMaster();
  }, []);

  const handleTypeChange = (newType) => {
    setTrxType(newType);
    if (newType === 'income' && incomeAccounts.length > 0) {
      setSelectedOppositeAccountId(incomeAccounts[0].id);
    } else if (newType === 'expense' && expenseAccounts.length > 0) {
      setSelectedOppositeAccountId(expenseAccounts[0].id);
    } else if (newType === 'transfer' && kasAccounts.length > 1) {
      setSelectedOppositeAccountId(kasAccounts[1].id);
    }
  };

  const handleAmountChange = (text) => {
    const cleaned = text.replace(/[^0-9]/g, '');
    setRawAmount(cleaned);
  };

  const numericAmount = parseRawAmount(rawAmount);

  // Selected account objects for display (Simple Mode)
  const selectedKasAccount =
    kasAccounts.find((a) => a.id === selectedKasAccountId) ||
    allAccounts.find((a) => a.id === selectedKasAccountId);

  const getOppositeAccountOptions = () => {
    if (trxType === 'income') return incomeAccounts;
    if (trxType === 'expense') return expenseAccounts;
    return kasAccounts;
  };

  const selectedOppositeAccount =
    getOppositeAccountOptions().find((a) => a.id === selectedOppositeAccountId) ||
    allAccounts.find((a) => a.id === selectedOppositeAccountId);

  // Selected Job Costing items
  const selectedDept = departments.find((d) => d.id === selectedDepartmentId);
  const selectedProj = projects.find((p) => p.id === selectedProjectId);
  const selectedContact = contacts.find((c) => c.id === selectedContactId);
  const selectedTag = tags.find((t) => t.id === selectedTagId);
  const selectedTax = taxes.find((t) => t.id === selectedTaxId);

  // ===================== COMPOUND JOURNAL ITEM HANDLERS =====================
  const addJournalLine = () => {
    setJournalItems((prev) => [
      ...prev,
      { id: String(Date.now()), account_id: null, debit: '', credit: '', memo: '' },
    ]);
  };

  const removeJournalLine = (index) => {
    if (journalItems.length <= 2) {
      Alert.alert('Perhatian', 'Jurnal majemuk minimal harus memiliki 2 baris akun.');
      return;
    }
    setJournalItems((prev) => prev.filter((_, idx) => idx !== index));
  };

  const updateJournalItem = (index, field, value) => {
    setJournalItems((prev) => {
      const copy = [...prev];
      copy[index] = { ...copy[index], [field]: value };
      return copy;
    });
  };

  // Compound Balance Calculation
  const totalDebit = journalItems.reduce((acc, it) => acc + (parseRawAmount(it.debit) || 0), 0);
  const totalCredit = journalItems.reduce((acc, it) => acc + (parseRawAmount(it.credit) || 0), 0);
  const isJournalBalanced = totalDebit > 0 && totalDebit === totalCredit;
  const journalDiff = Math.abs(totalDebit - totalCredit);

  // ===================== SUBMIT TRANSACTION =====================
  const handleSubmit = async () => {
    if (trxType === 'journal') {
      // Validasi Jurnal Majemuk
      if (journalItems.length < 2) {
        Alert.alert('Perhatian', 'Jurnal majemuk minimal membutuhkan 2 baris akun.');
        return;
      }

      for (let i = 0; i < journalItems.length; i++) {
        const it = journalItems[i];
        if (!it.account_id) {
          Alert.alert('Perhatian', `Baris ke-${i + 1} belum memilih akun.`);
          return;
        }
        const d = parseRawAmount(it.debit);
        const c = parseRawAmount(it.credit);
        if (d === 0 && c === 0) {
          Alert.alert('Perhatian', `Baris ke-${i + 1} harus mengisi nominal Debit atau Kredit.`);
          return;
        }
      }

      if (!isJournalBalanced) {
        Alert.alert(
          'Jurnal Belum Seimbang!',
          `Total Debit (${formatRupiah(totalDebit)}) tidak sama dengan Total Kredit (${formatRupiah(totalCredit)}).\nSelisih: ${formatRupiah(journalDiff)}`
        );
        return;
      }

      setSubmitting(true);
      try {
        const payload = {
          date,
          type: 'journal',
          notes: notes.trim() || 'Jurnal Majemuk via Mobile',
          department_id: selectedDepartmentId,
          project_id: selectedProjectId,
          contact_id: selectedContactId,
          tag_id: selectedTagId,
          tax_id: selectedTaxId,
          items: journalItems.map((it) => ({
            account_id: it.account_id,
            debit: parseRawAmount(it.debit),
            credit: parseRawAmount(it.credit),
            memo: it.memo || notes || '',
          })),
        };

        const res = await financeApi.createTransaction(payload);
        if (res?.status === 'success') {
          Alert.alert(
            'Jurnal Berhasil Disimpan!',
            'Transaksi jurnal majemuk telah berhasil dijurnal dan tersinkronisasi ke server.',
            [{ text: 'OK', onPress: () => onSuccess && onSuccess() }]
          );
        }
      } catch (err) {
        Alert.alert('Gagal Menyimpan Jurnal', err.message || 'Terjadi kesalahan pada server.');
      } finally {
        setSubmitting(false);
      }
      return;
    }

    // Validasi Transaksi Cepat (Income, Expense, Transfer)
    if (numericAmount <= 0) {
      Alert.alert('Perhatian', 'Harap masukkan nominal transaksi lebih dari 0.');
      return;
    }

    if (!selectedKasAccountId || !selectedOppositeAccountId) {
      Alert.alert('Perhatian', 'Harap pilih akun kas dan akun kategori.');
      return;
    }

    if (trxType === 'transfer' && selectedKasAccountId === selectedOppositeAccountId) {
      Alert.alert('Perhatian', 'Akun kas sumber dan tujuan transfer tidak boleh sama.');
      return;
    }

    setSubmitting(true);
    try {
      let debitAccountId;
      let creditAccountId;

      if (trxType === 'income') {
        debitAccountId = selectedKasAccountId;
        creditAccountId = selectedOppositeAccountId;
      } else if (trxType === 'expense') {
        debitAccountId = selectedOppositeAccountId;
        creditAccountId = selectedKasAccountId;
      } else {
        debitAccountId = selectedOppositeAccountId;
        creditAccountId = selectedKasAccountId;
      }

      const payload = {
        date,
        type: trxType,
        debit_account_id: debitAccountId,
        credit_account_id: creditAccountId,
        amount: numericAmount,
        notes: notes.trim() || (trxType === 'income' ? 'Pemasukan Kas' : trxType === 'expense' ? 'Pengeluaran Kas' : 'Transfer Antar Rekening'),
        department_id: selectedDepartmentId,
        project_id: selectedProjectId,
        contact_id: selectedContactId,
        tag_id: selectedTagId,
        tax_id: selectedTaxId,
      };

      const res = await financeApi.createTransaction(payload);
      if (res?.status === 'success') {
        Alert.alert(
          'Transaksi Berhasil!',
          'Data berhasil disimpan ke server. Kedua perangkat (iPhone & Android) kini telah tersinkronisasi.',
          [{ text: 'OK', onPress: () => onSuccess && onSuccess() }]
        );
      }
    } catch (err) {
      Alert.alert('Gagal Menyimpan', err.message || 'Terjadi kesalahan pada server.');
    } finally {
      setSubmitting(false);
    }
  };

  const kasLabel =
    trxType === 'income'
      ? 'Rekening Kas Penerimaan (Tujuan)'
      : trxType === 'expense'
      ? 'Sumber Kas / Rekening Pengeluaran'
      : 'Dari Rekening Kas (Sumber)';

  const oppositeLabel =
    trxType === 'income'
      ? 'Kategori Akun Pendapatan'
      : trxType === 'expense'
      ? 'Kategori Akun Beban / Pengeluaran'
      : 'Ke Rekening Kas Tujuan (Penerima)';

  return (
    <KeyboardAvoidingView
      behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
      style={styles.container}
    >
      <ScrollView
        contentContainerStyle={styles.scrollContent}
        keyboardShouldPersistTaps="handled"
      >
        {/* Type Switcher: Kas Masuk, Kas Keluar, Transfer, Jurnal Majemuk */}
        <View style={styles.typeSelector}>
          <TouchableOpacity
            style={[styles.typeBtn, trxType === 'income' && styles.typeBtnIncome]}
            onPress={() => handleTypeChange('income')}
          >
            <Ionicons
              name="add-circle"
              size={16}
              color={trxType === 'income' ? '#fff' : colors.income}
            />
            <Text style={[styles.typeBtnText, trxType === 'income' && styles.typeBtnTextActive]}>
              Masuk
            </Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={[styles.typeBtn, trxType === 'expense' && styles.typeBtnExpense]}
            onPress={() => handleTypeChange('expense')}
          >
            <Ionicons
              name="remove-circle"
              size={16}
              color={trxType === 'expense' ? '#fff' : colors.expense}
            />
            <Text style={[styles.typeBtnText, trxType === 'expense' && styles.typeBtnTextActive]}>
              Keluar
            </Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={[styles.typeBtn, trxType === 'transfer' && styles.typeBtnTransfer]}
            onPress={() => handleTypeChange('transfer')}
          >
            <Ionicons
              name="swap-horizontal"
              size={16}
              color={trxType === 'transfer' ? '#fff' : colors.transfer}
            />
            <Text style={[styles.typeBtnText, trxType === 'transfer' && styles.typeBtnTextActive]}>
              Transfer
            </Text>
          </TouchableOpacity>

          {/* JURNAL MAJEMUK */}
          <TouchableOpacity
            style={[styles.typeBtn, trxType === 'journal' && styles.typeBtnJournal]}
            onPress={() => handleTypeChange('journal')}
          >
            <Ionicons
              name="receipt"
              size={16}
              color={trxType === 'journal' ? '#fff' : colors.journal}
            />
            <Text style={[styles.typeBtnText, trxType === 'journal' && styles.typeBtnTextActive]}>
              Majemuk
            </Text>
          </TouchableOpacity>
        </View>

        {loadingMaster ? (
          <View style={styles.loadingBox}>
            <ActivityIndicator size="small" color={colors.primaryLight} />
            <Text style={styles.loadingText}>Menyiapkan akun & struktur master data...</Text>
          </View>
        ) : trxType === 'journal' ? (
          /* =====================================================================
             MODE JURNAL MAJEMUK (COMPOUND MULTI-LINE JOURNAL ENTRY)
             ===================================================================== */
          <View>
            {/* Live Balance Summary Banner */}
            <View
              style={[
                styles.journalBalanceCard,
                {
                  borderColor: isJournalBalanced ? colors.incomeBorder : colors.expenseBorder,
                  backgroundColor: isJournalBalanced ? colors.incomeLight : colors.expenseLight,
                },
              ]}
            >
              <View style={styles.balanceStatusRow}>
                <View style={styles.balanceTag}>
                  <Text style={styles.balanceTagLabel}>STATUS KESEIMBANGAN JURNAL</Text>
                  <Text
                    style={[
                      styles.balanceStatusText,
                      { color: isJournalBalanced ? colors.income : colors.expense },
                    ]}
                  >
                    {isJournalBalanced ? 'SEIMBANG (BALANCED)' : `SELISIH: ${formatRupiah(journalDiff)}`}
                  </Text>
                </View>
                <View
                  style={[
                    styles.balanceIconBox,
                    { backgroundColor: isJournalBalanced ? colors.income : colors.expense },
                  ]}
                >
                  <Ionicons
                    name={isJournalBalanced ? 'checkmark' : 'alert'}
                    size={18}
                    color="#fff"
                  />
                </View>
              </View>

              <View style={styles.balanceNumbersRow}>
                <View style={{ flex: 1 }}>
                  <Text style={styles.balanceSmallLabel}>Total Debit (D):</Text>
                  <Text style={[styles.balanceNumber, { color: colors.income }]}>
                    {formatRupiah(totalDebit)}
                  </Text>
                </View>
                <View style={{ flex: 1, alignItems: 'flex-end' }}>
                  <Text style={styles.balanceSmallLabel}>Total Kredit (K):</Text>
                  <Text style={[styles.balanceNumber, { color: colors.expense }]}>
                    {formatRupiah(totalCredit)}
                  </Text>
                </View>
              </View>
            </View>

            {/* List of Dynamic Journal Lines */}
            <View style={styles.formCard}>
              <View style={styles.linesHeaderRow}>
                <Text style={styles.cardHeaderTitle}>Baris Jurnal Akuntansi</Text>
                <TouchableOpacity style={styles.addLineBtn} onPress={addJournalLine}>
                  <Ionicons name="add" size={16} color="#fff" />
                  <Text style={styles.addLineText}>Tambah Baris</Text>
                </TouchableOpacity>
              </View>

              {journalItems.map((item, idx) => {
                const itemAccount = allAccounts.find((a) => a.id === item.account_id);
                return (
                  <View key={item.id} style={styles.journalRowCard}>
                    <View style={styles.jRowTop}>
                      <Text style={styles.jRowIndexText}>Baris #{idx + 1}</Text>
                      {journalItems.length > 2 && (
                        <TouchableOpacity
                          style={styles.trashBtn}
                          onPress={() => removeJournalLine(idx)}
                        >
                          <Ionicons name="trash-outline" size={16} color={colors.danger} />
                        </TouchableOpacity>
                      )}
                    </View>

                    {/* Account Selector Combo */}
                    <TouchableOpacity
                      style={styles.comboSelector}
                      onPress={() => setShowJournalAccountModalIndex(idx)}
                    >
                      <View style={styles.comboLeft}>
                        {itemAccount ? (
                          <>
                            <View style={styles.comboBadge}>
                              <Text style={styles.comboBadgeText}>{itemAccount.code}</Text>
                            </View>
                            <View style={{ flex: 1 }}>
                              <Text style={styles.comboSelectedText} numberOfLines={1}>
                                {itemAccount.name}
                              </Text>
                              <Text style={styles.comboCategoryText} numberOfLines={1}>
                                {itemAccount.category}
                              </Text>
                            </View>
                          </>
                        ) : (
                          <Text style={styles.comboPlaceholder}>Pilih Akun Rekening...</Text>
                        )}
                      </View>
                      <Ionicons name="chevron-down" size={16} color={colors.textSecondary} />
                    </TouchableOpacity>

                    {/* Debit and Credit inputs side-by-side */}
                    <View style={styles.debitCreditRow}>
                      <View style={{ flex: 1, marginRight: 6 }}>
                        <Text style={styles.fieldSubLabel}>Debit (D)</Text>
                        <View style={styles.inputWrapper}>
                          <TextInput
                            style={styles.textInput}
                            keyboardType="numeric"
                            placeholder="0"
                            placeholderTextColor={colors.textMuted}
                            value={item.debit}
                            onChangeText={(val) => {
                              const cl = val.replace(/[^0-9]/g, '');
                              updateJournalItem(idx, 'debit', cl);
                              if (cl !== '') updateJournalItem(idx, 'credit', '');
                            }}
                          />
                        </View>
                      </View>

                      <View style={{ flex: 1, marginLeft: 6 }}>
                        <Text style={styles.fieldSubLabel}>Kredit (K)</Text>
                        <View style={styles.inputWrapper}>
                          <TextInput
                            style={styles.textInput}
                            keyboardType="numeric"
                            placeholder="0"
                            placeholderTextColor={colors.textMuted}
                            value={item.credit}
                            onChangeText={(val) => {
                              const cl = val.replace(/[^0-9]/g, '');
                              updateJournalItem(idx, 'credit', cl);
                              if (cl !== '') updateJournalItem(idx, 'debit', '');
                            }}
                          />
                        </View>
                      </View>
                    </View>

                    {/* Memo per Line */}
                    <TextInput
                      style={styles.lineMemoInput}
                      placeholder="Memo / Catatan baris ini (opsional)..."
                      placeholderTextColor={colors.textMuted}
                      value={item.memo}
                      onChangeText={(val) => updateJournalItem(idx, 'memo', val)}
                    />
                  </View>
                );
              })}
            </View>
          </View>
        ) : (
          /* =====================================================================
             MODE TRANSAKSI CEPAT (KAS MASUK, KELUAR, TRANSFER)
             ===================================================================== */
          <View>
            {/* Big Amount Card */}
            <View style={styles.amountCard}>
              <Text style={styles.amountLabel}>Nominal Transaksi</Text>
              <View style={styles.amountInputRow}>
                <Text style={styles.rpPrefix}>Rp</Text>
                <TextInput
                  style={styles.amountInput}
                  keyboardType="numeric"
                  placeholder="0"
                  placeholderTextColor={colors.textMuted}
                  value={rawAmount}
                  onChangeText={handleAmountChange}
                />
              </View>
              <Text style={styles.amountPreview}>
                Terbaca: {formatRupiah(numericAmount)}
              </Text>
            </View>

            <View style={styles.formCard}>
              {/* Rekening Kas */}
              <Text style={styles.fieldLabel}>{kasLabel}</Text>
              <TouchableOpacity
                style={styles.comboSelector}
                onPress={() => setShowKasModal(true)}
                activeOpacity={0.7}
              >
                <View style={styles.comboLeft}>
                  {selectedKasAccount ? (
                    <>
                      <View style={styles.comboBadge}>
                        <Text style={styles.comboBadgeText}>{selectedKasAccount.code}</Text>
                      </View>
                      <View style={{ flex: 1 }}>
                        <Text style={styles.comboSelectedText} numberOfLines={1}>
                          {selectedKasAccount.name}
                        </Text>
                        <Text style={styles.comboCategoryText} numberOfLines={1}>
                          {selectedKasAccount.category || 'Kas & Bank'}
                        </Text>
                      </View>
                    </>
                  ) : (
                    <Text style={styles.comboPlaceholder}>Pilih Akun Kas...</Text>
                  )}
                </View>
                <View style={styles.comboRightIcon}>
                  <Ionicons name="search" size={15} color={colors.primaryLight} style={{ marginRight: 4 }} />
                  <Ionicons name="chevron-down" size={18} color={colors.textSecondary} />
                </View>
              </TouchableOpacity>

              {/* Akun Lawan */}
              <Text style={[styles.fieldLabel, { marginTop: 14 }]}>{oppositeLabel}</Text>
              <TouchableOpacity
                style={styles.comboSelector}
                onPress={() => setShowOppositeModal(true)}
                activeOpacity={0.7}
              >
                <View style={styles.comboLeft}>
                  {selectedOppositeAccount ? (
                    <>
                      <View style={[styles.comboBadge, { backgroundColor: 'rgba(99, 102, 241, 0.25)', borderColor: colors.primary }]}>
                        <Text style={[styles.comboBadgeText, { color: colors.primaryLight }]}>
                          {selectedOppositeAccount.code}
                        </Text>
                      </View>
                      <View style={{ flex: 1 }}>
                        <Text style={styles.comboSelectedText} numberOfLines={1}>
                          {selectedOppositeAccount.name}
                        </Text>
                        <Text style={styles.comboCategoryText} numberOfLines={1}>
                          {selectedOppositeAccount.category || (trxType === 'income' ? 'Pendapatan' : 'Beban')}
                        </Text>
                      </View>
                    </>
                  ) : (
                    <Text style={styles.comboPlaceholder}>
                      {trxType === 'income' ? 'Pilih Kategori Pendapatan...' : 'Pilih Kategori Beban...'}
                    </Text>
                  )}
                </View>
                <View style={styles.comboRightIcon}>
                  <Ionicons name="search" size={15} color={colors.primaryLight} style={{ marginRight: 4 }} />
                  <Ionicons name="chevron-down" size={18} color={colors.textSecondary} />
                </View>
              </TouchableOpacity>
            </View>
          </View>
        )}

        {/* =====================================================================
           🏢 ALOKASI DEPARTEMEN & PROYEK (JOB COSTING) - PERSIS GAMBAR WEB
           ===================================================================== */}
        {!loadingMaster && (
          <View style={styles.jobCostingCard}>
            <View style={styles.jobCostingHeader}>
              <View style={styles.jcHeaderLeft}>
                <Ionicons name="business" size={18} color={colors.primaryLight} />
                <Text style={styles.jobCostingTitle}>
                  Alokasi Departemen & Proyek (Job Costing)
                </Text>
              </View>
              <Text style={styles.jcHeaderRight}>Struktur Finansial</Text>
            </View>

            {/* Row 1: Departemen & Proyek */}
            <View style={styles.jcGridRow}>
              {/* Departemen */}
              <View style={{ flex: 1, marginRight: 6 }}>
                <Text style={styles.jcFieldLabel}>Departemen / Divisi (Opsional)</Text>
                <TouchableOpacity
                  style={styles.jcDropdownBtn}
                  onPress={() => setShowDeptModal(true)}
                  activeOpacity={0.7}
                >
                  <Text
                    style={[
                      styles.jcDropdownText,
                      selectedDept && styles.jcDropdownTextSelected,
                    ]}
                    numberOfLines={1}
                  >
                    {selectedDept ? selectedDept.name : '-- Tanpa Departemen --'}
                  </Text>
                  <Ionicons name="chevron-down" size={16} color={colors.textSecondary} />
                </TouchableOpacity>
              </View>

              {/* Proyek */}
              <View style={{ flex: 1, marginLeft: 6 }}>
                <Text style={styles.jcFieldLabel}>Proyek / Pekerjaan (Opsional)</Text>
                <TouchableOpacity
                  style={styles.jcDropdownBtn}
                  onPress={() => setShowProjModal(true)}
                  activeOpacity={0.7}
                >
                  <Text
                    style={[
                      styles.jcDropdownText,
                      selectedProj && styles.jcDropdownTextSelected,
                    ]}
                    numberOfLines={1}
                  >
                    {selectedProj ? selectedProj.name : '-- Tanpa Proyek --'}
                  </Text>
                  <Ionicons name="chevron-down" size={16} color={colors.textSecondary} />
                </TouchableOpacity>
              </View>
            </View>

            {/* Row 2: Pelanggan/Vendor & Tag Label */}
            <View style={[styles.jcGridRow, { marginTop: 12 }]}>
              {/* Kontak */}
              <View style={{ flex: 1, marginRight: 6 }}>
                <Text style={styles.jcFieldLabel}>Pelanggan / Vendor (Opsional)</Text>
                <TouchableOpacity
                  style={styles.jcDropdownBtn}
                  onPress={() => setShowContactModal(true)}
                  activeOpacity={0.7}
                >
                  <Text
                    style={[
                      styles.jcDropdownText,
                      selectedContact && styles.jcDropdownTextSelected,
                    ]}
                    numberOfLines={1}
                  >
                    {selectedContact ? selectedContact.name : 'Tanpa Kontak...'}
                  </Text>
                  <Ionicons name="people-outline" size={16} color={colors.textSecondary} />
                </TouchableOpacity>
              </View>

              {/* Tag Label */}
              <View style={{ flex: 1, marginLeft: 6 }}>
                <Text style={styles.jcFieldLabel}>Tag / Label Bebas (# Opsional)</Text>
                <TouchableOpacity
                  style={styles.jcDropdownBtn}
                  onPress={() => setShowTagModal(true)}
                  activeOpacity={0.7}
                >
                  <Text
                    style={[
                      styles.jcDropdownText,
                      selectedTag && styles.jcDropdownTextSelected,
                    ]}
                    numberOfLines={1}
                  >
                    {selectedTag ? `#${selectedTag.name}` : '-- Tanpa Tag Label --'}
                  </Text>
                  <Ionicons name="pricetag-outline" size={15} color={colors.textSecondary} />
                </TouchableOpacity>
              </View>
            </View>

            {/* Pajak PPN / PPh Option */}
            <TouchableOpacity
              style={styles.taxToggleRow}
              onPress={() => setShowTaxModal(true)}
              activeOpacity={0.7}
            >
              <Ionicons
                name={selectedTax ? 'checkbox' : 'add-circle-outline'}
                size={18}
                color={selectedTax ? colors.primaryLight : colors.primaryLight}
              />
              <Text style={styles.taxToggleText}>
                {selectedTax
                  ? `Pajak: ${selectedTax.name} (${selectedTax.rate}%)`
                  : '+ Tambahkan Pajak (PPN/PPh)'}
              </Text>
            </TouchableOpacity>
          </View>
        )}

        {/* Notes & Date General */}
        <View style={styles.formCard}>
          <Text style={styles.fieldLabel}>Keterangan / Memo Utama</Text>
          <View style={styles.inputWrapper}>
            <Ionicons name="document-text-outline" size={18} color={colors.textMuted} />
            <TextInput
              style={styles.textInput}
              placeholder="Misal: Pembayaran faktur, belanja operasional..."
              placeholderTextColor={colors.textMuted}
              value={notes}
              onChangeText={setNotes}
            />
          </View>

          <Text style={[styles.fieldLabel, { marginTop: 12 }]}>Tanggal Transaksi (YYYY-MM-DD)</Text>
          <View style={styles.inputWrapper}>
            <Ionicons name="calendar-outline" size={18} color={colors.textMuted} />
            <TextInput
              style={styles.textInput}
              value={date}
              onChangeText={setDate}
              placeholder="YYYY-MM-DD"
              placeholderTextColor={colors.textMuted}
            />
          </View>
        </View>

        {/* Submit Button */}
        <TouchableOpacity
          style={[styles.submitBtn, submitting && styles.submitBtnDisabled]}
          onPress={handleSubmit}
          disabled={submitting}
          activeOpacity={0.8}
        >
          {submitting ? (
            <ActivityIndicator color="#fff" size="small" />
          ) : (
            <>
              <Ionicons name="cloud-upload-outline" size={20} color="#fff" />
              <Text style={styles.submitBtnText}>
                {trxType === 'journal'
                  ? 'Simpan Jurnal Majemuk'
                  : 'Simpan & Sinkronkan ke Server'}
              </Text>
            </>
          )}
        </TouchableOpacity>
      </ScrollView>

      {/* =====================================================================
         MODAL PICKERS
         ===================================================================== */}
      {/* 1. Modal Akun Kas (Simple Mode) */}
      <AccountPickerModal
        visible={showKasModal}
        title={kasLabel}
        accounts={kasAccounts}
        selectedId={selectedKasAccountId}
        onSelect={(acc) => setSelectedKasAccountId(acc.id)}
        onClose={() => setShowKasModal(false)}
      />

      {/* 2. Modal Akun Lawan (Simple Mode) */}
      <AccountPickerModal
        visible={showOppositeModal}
        title={oppositeLabel}
        accounts={getOppositeAccountOptions()}
        selectedId={selectedOppositeAccountId}
        onSelect={(acc) => setSelectedOppositeAccountId(acc.id)}
        onClose={() => setShowOppositeModal(false)}
      />

      {/* 3. Modal Akun per Baris Jurnal Majemuk */}
      <AccountPickerModal
        visible={showJournalAccountModalIndex !== null}
        title={`Pilih Akun Baris #${(showJournalAccountModalIndex ?? 0) + 1}`}
        accounts={allAccounts}
        selectedId={
          showJournalAccountModalIndex !== null
            ? journalItems[showJournalAccountModalIndex]?.account_id
            : null
        }
        onSelect={(acc) => {
          if (showJournalAccountModalIndex !== null) {
            updateJournalItem(showJournalAccountModalIndex, 'account_id', acc.id);
          }
        }}
        onClose={() => setShowJournalAccountModalIndex(null)}
      />

      {/* 4. Modal Departemen */}
      <SelectPickerModal
        visible={showDeptModal}
        title="Departemen / Divisi"
        items={departments}
        selectedId={selectedDepartmentId}
        clearLabel="-- Tanpa Departemen --"
        onSelect={(d) => setSelectedDepartmentId(d ? d.id : null)}
        onClose={() => setShowDeptModal(false)}
      />

      {/* 5. Modal Proyek */}
      <SelectPickerModal
        visible={showProjModal}
        title="Proyek / Pekerjaan"
        items={projects}
        selectedId={selectedProjectId}
        clearLabel="-- Tanpa Proyek --"
        onSelect={(p) => setSelectedProjectId(p ? p.id : null)}
        onClose={() => setShowProjModal(false)}
      />

      {/* 6. Modal Kontak (Pelanggan / Vendor) */}
      <SelectPickerModal
        visible={showContactModal}
        title="Pelanggan / Vendor"
        items={contacts}
        selectedId={selectedContactId}
        clearLabel="Tanpa Kontak..."
        onSelect={(c) => setSelectedContactId(c ? c.id : null)}
        onClose={() => setShowContactModal(false)}
      />

      {/* 7. Modal Tag / Label */}
      <SelectPickerModal
        visible={showTagModal}
        title="Tag / Label Bebas"
        items={tags}
        selectedId={selectedTagId}
        clearLabel="-- Tanpa Tag Label --"
        onSelect={(t) => setSelectedTagId(t ? t.id : null)}
        onClose={() => setShowTagModal(false)}
      />

      {/* 8. Modal Pajak */}
      <SelectPickerModal
        visible={showTaxModal}
        title="Pajak (PPN/PPh)"
        items={taxes.map((tx) => ({ ...tx, subtitle: `Tarif: ${tx.rate}%` }))}
        selectedId={selectedTaxId}
        clearLabel="-- Tanpa Pajak --"
        onSelect={(tx) => setSelectedTaxId(tx ? tx.id : null)}
        onClose={() => setShowTaxModal(false)}
      />
    </KeyboardAvoidingView>
  );
}

const getStyles = (colors, isDark) =>
  StyleSheet.create({
    container: {
    flex: 1,
    backgroundColor: colors.background,
  },
  scrollContent: {
    padding: 14,
    paddingBottom: 110,
  },
  typeSelector: {
    flexDirection: 'row',
    gap: 6,
    marginBottom: 14,
  },
  typeBtn: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 4,
    paddingVertical: 11,
    borderRadius: 12,
    backgroundColor: colors.surfaceCard,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  typeBtnIncome: {
    backgroundColor: colors.income,
    borderColor: colors.income,
  },
  typeBtnExpense: {
    backgroundColor: colors.expense,
    borderColor: colors.expense,
  },
  typeBtnTransfer: {
    backgroundColor: colors.transfer,
    borderColor: colors.transfer,
  },
  typeBtnJournal: {
    backgroundColor: colors.journal,
    borderColor: colors.journal,
  },
  typeBtnText: {
    fontSize: 11,
    fontWeight: '700',
    color: colors.textSecondary,
  },
  typeBtnTextActive: {
    color: '#fff',
  },
  amountCard: {
    backgroundColor: colors.surfaceCard,
    borderRadius: 16,
    padding: 18,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    marginBottom: 14,
    alignItems: 'center',
  },
  amountLabel: {
    fontSize: 11,
    fontWeight: '700',
    color: colors.textMuted,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
    marginBottom: 6,
  },
  amountInputRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
  },
  rpPrefix: {
    fontSize: 22,
    fontWeight: '700',
    color: colors.textPrimary,
    marginRight: 6,
  },
  amountInput: {
    fontSize: 32,
    fontWeight: '800',
    color: colors.primaryLight,
    minWidth: 150,
    textAlign: 'center',
  },
  amountPreview: {
    fontSize: 13,
    color: colors.textSecondary,
    marginTop: 6,
  },
  formCard: {
    backgroundColor: colors.surface,
    borderRadius: 16,
    padding: 16,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    marginBottom: 14,
  },
  cardHeaderTitle: {
    fontSize: 13,
    fontWeight: '700',
    color: colors.textPrimary,
    textTransform: 'uppercase',
    letterSpacing: 0.4,
  },
  fieldLabel: {
    fontSize: 12,
    fontWeight: '700',
    color: colors.textSecondary,
    marginBottom: 6,
    textTransform: 'uppercase',
    letterSpacing: 0.3,
  },
  fieldSubLabel: {
    fontSize: 11,
    fontWeight: '600',
    color: colors.textMuted,
    marginBottom: 4,
  },
  comboSelector: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: colors.inputBg,
    borderRadius: 12,
    padding: 12,
    borderWidth: 1,
    borderColor: colors.inputBorder,
  },
  comboLeft: {
    flexDirection: 'row',
    alignItems: 'center',
    flex: 1,
    marginRight: 10,
  },
  comboBadge: {
    backgroundColor: colors.surfaceHighlight,
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: 6,
    marginRight: 10,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  comboBadgeText: {
    fontSize: 12,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  comboSelectedText: {
    fontSize: 13,
    fontWeight: '600',
    color: colors.textPrimary,
  },
  comboCategoryText: {
    fontSize: 11,
    color: colors.textMuted,
    marginTop: 1,
  },
  comboPlaceholder: {
    fontSize: 13,
    color: colors.textMuted,
  },
  comboRightIcon: {
    flexDirection: 'row',
    alignItems: 'center',
  },
  inputWrapper: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.inputBg,
    borderRadius: 12,
    borderWidth: 1,
    borderColor: colors.inputBorder,
    paddingHorizontal: 12,
    marginTop: 2,
    gap: 8,
  },
  textInput: {
    flex: 1,
    color: colors.textPrimary,
    fontSize: 13,
    paddingVertical: 10,
  },

  // Job Costing Styling (Identical to Web Card)
  jobCostingCard: {
    backgroundColor: colors.surface,
    borderRadius: 16,
    padding: 16,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    marginBottom: 14,
  },
  jobCostingHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 12,
    paddingBottom: 8,
    borderBottomWidth: 1,
    borderBottomColor: colors.surfaceBorder,
  },
  jcHeaderLeft: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    flex: 1,
  },
  jobCostingTitle: {
    fontSize: 13,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  jcHeaderRight: {
    fontSize: 10,
    color: colors.textMuted,
    textTransform: 'uppercase',
  },
  jcGridRow: {
    flexDirection: 'row',
  },
  jcFieldLabel: {
    fontSize: 11,
    fontWeight: '600',
    color: colors.textSecondary,
    marginBottom: 6,
  },
  jcDropdownBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: colors.inputBg,
    borderRadius: 10,
    paddingHorizontal: 10,
    paddingVertical: 10,
    borderWidth: 1,
    borderColor: colors.inputBorder,
  },
  jcDropdownText: {
    fontSize: 12,
    color: colors.textMuted,
    flex: 1,
    marginRight: 4,
  },
  jcDropdownTextSelected: {
    color: colors.primaryLight,
    fontWeight: '600',
  },
  taxToggleRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    marginTop: 14,
    paddingTop: 10,
    borderTopWidth: 1,
    borderTopColor: colors.surfaceBorder,
  },
  taxToggleText: {
    fontSize: 12,
    fontWeight: '600',
    color: colors.primaryLight,
  },

  // Compound Journal Styling
  journalBalanceCard: {
    borderRadius: 16,
    padding: 16,
    borderWidth: 1,
    marginBottom: 14,
  },
  balanceStatusRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 10,
  },
  balanceTag: {
    flex: 1,
  },
  balanceTagLabel: {
    fontSize: 10,
    fontWeight: '700',
    color: colors.textMuted,
    letterSpacing: 0.5,
  },
  balanceStatusText: {
    fontSize: 15,
    fontWeight: '800',
    marginTop: 2,
  },
  balanceIconBox: {
    width: 32,
    height: 32,
    borderRadius: 16,
    alignItems: 'center',
    justifyContent: 'center',
  },
  balanceNumbersRow: {
    flexDirection: 'row',
    borderTopWidth: 1,
    borderTopColor: 'rgba(255,255,255,0.08)',
    paddingTop: 10,
  },
  balanceSmallLabel: {
    fontSize: 11,
    color: colors.textMuted,
  },
  balanceNumber: {
    fontSize: 16,
    fontWeight: '800',
    marginTop: 2,
  },
  linesHeaderRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 12,
  },
  addLineBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    backgroundColor: colors.primary,
    paddingHorizontal: 10,
    paddingVertical: 6,
    borderRadius: 8,
  },
  addLineText: {
    color: '#fff',
    fontSize: 11,
    fontWeight: '700',
  },
  journalRowCard: {
    backgroundColor: colors.surfaceCard,
    borderRadius: 14,
    padding: 12,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    marginBottom: 10,
  },
  jRowTop: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
  },
  jRowIndexText: {
    fontSize: 11,
    fontWeight: '700',
    color: colors.textMuted,
  },
  trashBtn: {
    padding: 4,
  },
  debitCreditRow: {
    flexDirection: 'row',
    marginTop: 8,
    marginBottom: 8,
  },
  lineMemoInput: {
    backgroundColor: colors.inputBg,
    borderRadius: 10,
    borderWidth: 1,
    borderColor: colors.inputBorder,
    paddingHorizontal: 10,
    paddingVertical: 8,
    fontSize: 12,
    color: colors.textPrimary,
  },
  loadingBox: {
    padding: 24,
    alignItems: 'center',
    gap: 8,
  },
  loadingText: {
    fontSize: 12,
    color: colors.textMuted,
  },
  submitBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: colors.primary,
    borderRadius: 14,
    paddingVertical: 14,
    gap: 8,
    marginTop: 4,
  },
  submitBtnDisabled: {
    opacity: 0.6,
  },
  submitBtnText: {
    color: '#fff',
    fontSize: 15,
    fontWeight: '700',
  },
});
