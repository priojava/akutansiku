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

export default function SelectPickerModal({
  visible,
  title = 'Pilih Opsi',
  items = [],
  selectedId,
  onSelect,
  onClose,
  allowClear = true,
  clearLabel = '-- Tanpa Pilihan --',
}) {
  const { colors: c } = useTheme();
  const [search, setSearch] = useState('');

  const filteredItems = useMemo(() => {
    if (!search.trim()) return items;
    const q = search.toLowerCase();
    return items.filter(
      (it) =>
        (it.name && it.name.toLowerCase().includes(q)) ||
        (it.code && it.code.toLowerCase().includes(q)) ||
        (it.subtitle && it.subtitle.toLowerCase().includes(q))
    );
  }, [items, search]);

  const handleSelect = (item) => {
    onSelect(item);
    setSearch('');
    onClose();
  };

  const handleClear = () => {
    onSelect(null);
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
              <Ionicons name="options-outline" size={18} color={c.primaryLight} />
              <Text style={[styles.headerTitle, { color: c.textPrimary }]}>{title}</Text>
            </View>
            <TouchableOpacity onPress={handleClose} style={styles.closeBtn}>
              <Ionicons name="close" size={22} color={c.textSecondary} />
            </TouchableOpacity>
          </View>

          {/* Search Bar */}
          <View style={[styles.searchContainer, { backgroundColor: c.surface }]}>
            <View style={[styles.searchWrapper, { backgroundColor: c.inputBg, borderColor: c.inputBorder }]}>
              <Ionicons name="search" size={16} color={c.textMuted} />
              <TextInput
                style={[styles.searchInput, { color: c.textPrimary }]}
                placeholder="Ketik untuk mencari..."
                placeholderTextColor={c.textMuted}
                value={search}
                onChangeText={setSearch}
                autoCorrect={false}
                autoCapitalize="none"
              />
              {search !== '' && (
                <TouchableOpacity onPress={() => setSearch('')}>
                  <Ionicons name="close-circle" size={16} color={colors.textMuted} />
                </TouchableOpacity>
              )}
            </View>
          </View>

          {/* Clear / Tanpa Option */}
          {allowClear && (
            <TouchableOpacity style={styles.clearOptionBtn} onPress={handleClear}>
              <Ionicons name="close-circle-outline" size={18} color={colors.textMuted} />
              <Text style={styles.clearOptionText}>{clearLabel}</Text>
              {!selectedId && (
                <Ionicons name="checkmark" size={18} color={colors.primaryLight} />
              )}
            </TouchableOpacity>
          )}

          {/* List */}
          <FlatList
            data={filteredItems}
            keyExtractor={(item) => String(item.id)}
            keyboardShouldPersistTaps="handled"
            contentContainerStyle={styles.listContent}
            renderItem={({ item }) => {
              const isSelected = selectedId === item.id;
              return (
                <TouchableOpacity
                  style={[
                    styles.itemCard,
                    { backgroundColor: c.surfaceCard, borderColor: c.surfaceBorder },
                    isSelected && styles.itemCardActive,
                  ]}
                  onPress={() => handleSelect(item)}
                  activeOpacity={0.7}
                >
                  <View style={styles.itemInfo}>
                    <View style={styles.nameRow}>
                      {item.color && (
                        <View style={[styles.colorDot, { backgroundColor: item.color }]} />
                      )}
                      <Text
                        style={[styles.itemName, { color: c.textPrimary }, isSelected && styles.itemNameActive]}
                        numberOfLines={1}
                      >
                        {item.name}
                      </Text>
                      {item.code ? (
                        <View style={styles.codePill}>
                          <Text style={styles.codePillText}>{item.code}</Text>
                        </View>
                      ) : null}
                    </View>
                    {item.subtitle ? (
                      <Text style={styles.itemSub} numberOfLines={1}>
                        {item.subtitle}
                      </Text>
                    ) : null}
                  </View>

                  {isSelected && (
                    <Ionicons name="checkmark-circle" size={20} color={colors.primaryLight} />
                  )}
                </TouchableOpacity>
              );
            }}
            ListEmptyComponent={
              <View style={styles.emptyBox}>
                <Ionicons name="alert-circle-outline" size={32} color={colors.textMuted} />
                <Text style={styles.emptyTitle}>Tidak ada data ditemukan</Text>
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
    maxHeight: '80%',
    minHeight: '45%',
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
  clearOptionBtn: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: colors.surfaceBorder,
    backgroundColor: 'rgba(255,255,255,0.02)',
    gap: 10,
  },
  clearOptionText: {
    fontSize: 13,
    color: colors.textMuted,
    fontStyle: 'italic',
    flex: 1,
  },
  listContent: {
    paddingHorizontal: 16,
    paddingTop: 8,
    paddingBottom: 20,
  },
  itemCard: {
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
  itemCardActive: {
    borderColor: colors.primary,
    backgroundColor: 'rgba(99, 102, 241, 0.12)',
  },
  itemInfo: {
    flex: 1,
    marginRight: 10,
  },
  nameRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  colorDot: {
    width: 8,
    height: 8,
    borderRadius: 4,
  },
  itemName: {
    fontSize: 13,
    fontWeight: '600',
    color: colors.textPrimary,
  },
  itemNameActive: {
    color: colors.primaryLight,
    fontWeight: '700',
  },
  codePill: {
    backgroundColor: colors.surfaceHighlight,
    paddingHorizontal: 6,
    paddingVertical: 2,
    borderRadius: 4,
  },
  codePillText: {
    fontSize: 10,
    fontWeight: '700',
    color: colors.textSecondary,
  },
  itemSub: {
    fontSize: 11,
    color: colors.textMuted,
    marginTop: 2,
  },
  emptyBox: {
    padding: 30,
    alignItems: 'center',
    gap: 6,
  },
  emptyTitle: {
    fontSize: 13,
    color: colors.textMuted,
  },
});
