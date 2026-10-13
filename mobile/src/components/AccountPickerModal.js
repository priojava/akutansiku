import React, { useState, useMemo } from 'react';
import {
  Modal,
  View,
  Text,
  TextInput,
  TouchableOpacity,
  FlatList,
  StyleSheet,
  KeyboardAvoidingView,
  Platform,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { colors } from '../theme/colors';
import { useTheme } from '../context/ThemeContext';

export default function AccountPickerModal({
  visible,
  title = 'Pilih Akun',
  accounts = [],
  selectedId,
  onSelect,
  onClose,
}) {
  const { colors: c } = useTheme();
  const [search, setSearch] = useState('');

  // Filter accounts based on code or name
  const filteredAccounts = useMemo(() => {
    if (!search.trim()) return accounts;
    const q = search.toLowerCase();
    return accounts.filter(
      (a) =>
        (a.code && a.code.toLowerCase().includes(q)) ||
        (a.name && a.name.toLowerCase().includes(q)) ||
        (a.category && a.category.toLowerCase().includes(q))
    );
  }, [accounts, search]);

  const handleSelect = (account) => {
    onSelect(account);
    setSearch('');
    onClose();
  };

  const handleClose = () => {
    setSearch('');
    onClose();
  };

  return (
    <Modal visible={visible} animationType="slide" transparent onRequestClose={handleClose}>
      <KeyboardAvoidingView
        behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
        style={styles.overlay}
      >
        <View style={[styles.modalCard, { backgroundColor: c.surface, borderColor: c.surfaceBorder }]}>
          {/* Header */}
          <View style={[styles.header, { borderBottomColor: c.surfaceBorder }]}>
            <View style={styles.titleRow}>
              <Ionicons name="list" size={18} color={c.primaryLight} />
              <Text style={[styles.headerTitle, { color: c.textPrimary }]}>{title}</Text>
            </View>
            <TouchableOpacity onPress={handleClose} style={styles.closeBtn}>
              <Ionicons name="close" size={22} color={c.textSecondary} />
            </TouchableOpacity>
          </View>

          {/* Search Box */}
          <View style={[styles.searchContainer, { backgroundColor: c.surface }]}>
            <View style={[styles.searchWrapper, { backgroundColor: c.inputBg, borderColor: c.inputBorder }]}>
              <Ionicons name="search" size={16} color={c.textMuted} />
              <TextInput
                style={[styles.searchInput, { color: c.textPrimary }]}
                placeholder="Cari kode atau nama akun (cth: 1111, BCA, Gaji)..."
                placeholderTextColor={c.textMuted}
                value={search}
                onChangeText={setSearch}
                autoCorrect={false}
                autoCapitalize="none"
                clearButtonMode="while-editing"
              />
              {search !== '' && (
                <TouchableOpacity onPress={() => setSearch('')}>
                  <Ionicons name="close-circle" size={16} color={colors.textMuted} />
                </TouchableOpacity>
              )}
            </View>
          </View>

          {/* Count Badge */}
          <View style={styles.countRow}>
            <Text style={styles.countText}>
              Menampilkan {filteredAccounts.length} dari {accounts.length} akun
            </Text>
          </View>

          {/* Account List */}
          <FlatList
            data={filteredAccounts}
            keyExtractor={(item) => String(item.id)}
            keyboardShouldPersistTaps="handled"
            contentContainerStyle={styles.listContent}
            renderItem={({ item }) => {
              const isSelected = selectedId === item.id;
              return (
                <TouchableOpacity
                  style={[
                    styles.accountItem,
                    { backgroundColor: c.surfaceCard, borderColor: c.surfaceBorder },
                    isSelected && styles.accountItemActive,
                  ]}
                  onPress={() => handleSelect(item)}
                  activeOpacity={0.7}
                >
                  <View style={styles.itemLeft}>
                    <View style={[styles.codeBadge, isSelected && styles.codeBadgeActive]}>
                      <Text style={[styles.codeText, isSelected && styles.codeTextActive]}>
                        {item.code}
                      </Text>
                    </View>
                    <View style={styles.itemDetails}>
                      <Text
                        style={[styles.accountName, { color: c.textPrimary }, isSelected && styles.accountNameActive]}
                        numberOfLines={1}
                      >
                        {item.name}
                      </Text>
                      {item.category && (
                        <Text style={[styles.categoryText, { color: c.textMuted }]} numberOfLines={1}>
                          {item.category}
                        </Text>
                      )}
                    </View>
                  </View>

                  {isSelected && (
                    <Ionicons name="checkmark-circle" size={20} color={c.primaryLight} />
                  )}
                </TouchableOpacity>
              );
            }}
            ListEmptyComponent={
              <View style={styles.emptyBox}>
                <Ionicons name="search-outline" size={36} color={colors.textMuted} />
                <Text style={styles.emptyTitle}>Akun tidak ditemukan</Text>
                <Text style={styles.emptySub}>
                  Tidak ada akun yang cocok dengan kata kunci "{search}".
                </Text>
              </View>
            }
          />
        </View>
      </KeyboardAvoidingView>
    </Modal>
  );
}

const styles = StyleSheet.create({
  overlay: {
    flex: 1,
    backgroundColor: 'rgba(0,0,0,0.7)',
    justifyContent: 'flex-end',
  },
  modalCard: {
    backgroundColor: colors.surface,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    maxHeight: '85%',
    minHeight: '55%',
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
    paddingBottom: Platform.OS === 'ios' ? 24 : 12,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 20,
    paddingVertical: 16,
    borderBottomWidth: 1,
    borderBottomColor: colors.surfaceBorder,
  },
  titleRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  headerTitle: {
    fontSize: 16,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  closeBtn: {
    padding: 4,
  },
  searchContainer: {
    paddingHorizontal: 16,
    paddingTop: 12,
    paddingBottom: 6,
  },
  searchWrapper: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.inputBg,
    borderRadius: 12,
    paddingHorizontal: 12,
    borderWidth: 1,
    borderColor: colors.inputBorder,
    gap: 8,
  },
  searchInput: {
    flex: 1,
    color: colors.textPrimary,
    fontSize: 13,
    paddingVertical: 10,
  },
  countRow: {
    paddingHorizontal: 18,
    paddingVertical: 4,
  },
  countText: {
    fontSize: 11,
    color: colors.textMuted,
  },
  listContent: {
    paddingHorizontal: 16,
    paddingTop: 6,
    paddingBottom: 20,
  },
  accountItem: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: colors.surfaceCard,
    borderRadius: 12,
    padding: 12,
    marginBottom: 8,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  accountItemActive: {
    borderColor: colors.primary,
    backgroundColor: 'rgba(99, 102, 241, 0.12)',
  },
  itemLeft: {
    flexDirection: 'row',
    alignItems: 'center',
    flex: 1,
    marginRight: 10,
  },
  codeBadge: {
    backgroundColor: colors.surfaceHighlight,
    paddingHorizontal: 7,
    paddingVertical: 4,
    borderRadius: 6,
    marginRight: 10,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  codeBadgeActive: {
    backgroundColor: 'rgba(99, 102, 241, 0.25)',
    borderColor: colors.primary,
  },
  codeText: {
    fontSize: 12,
    fontWeight: '700',
    color: colors.textSecondary,
  },
  codeTextActive: {
    color: colors.primaryLight,
  },
  itemDetails: {
    flex: 1,
  },
  accountName: {
    fontSize: 13,
    fontWeight: '600',
    color: colors.textPrimary,
  },
  accountNameActive: {
    color: colors.primaryLight,
    fontWeight: '700',
  },
  categoryText: {
    fontSize: 11,
    color: colors.textMuted,
    marginTop: 2,
  },
  emptyBox: {
    padding: 40,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 6,
  },
  emptyTitle: {
    fontSize: 14,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  emptySub: {
    fontSize: 12,
    color: colors.textMuted,
    textAlign: 'center',
  },
});
