import React, { useState, useEffect } from 'react';
import {
  Modal,
  View,
  Text,
  TextInput,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
  ScrollView,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { colors } from '../theme/colors';
import { useTheme } from '../context/ThemeContext';
import { useAuth } from '../context/AuthContext';
import { testConnection } from '../api/client';

export default function ServerConfigModal({ visible, onClose }) {
  const { colors: c } = useTheme();
  const { apiUrl, updateApiUrl } = useAuth();
  const [inputUrl, setInputUrl] = useState(apiUrl);
  const [testing, setTesting] = useState(false);
  const [testResult, setTestResult] = useState(null);

  useEffect(() => {
    if (visible) {
      setInputUrl(apiUrl);
      setTestResult(null);
    }
  }, [visible, apiUrl]);

  const presets = [
    { label: 'Cloud Server (akutansiku.dayanatura.com)', url: 'https://akutansiku.dayanatura.com/api/v1' },
    { label: 'WiFi Laptop / LAN (10.10.10.178)', url: 'http://10.10.10.178:8000/api/v1' },
    { label: 'Hotspot Laptop (192.168.137.1)', url: 'http://192.168.137.1:8000/api/v1' },
    { label: 'Android Emulator (10.0.2.2)', url: 'http://10.0.2.2:8000/api/v1' },
    { label: 'Localhost Standalone (8000)', url: 'http://localhost:8000/api/v1' },
  ];

  const handleTest = async () => {
    setTesting(true);
    setTestResult(null);
    try {
      const result = await testConnection(inputUrl);
      setTestResult(result);
    } catch (e) {
      setTestResult({ ok: false, error: e.message });
    } finally {
      setTesting(false);
    }
  };

  const handleSave = async () => {
    if (!inputUrl.trim()) return;
    await updateApiUrl(inputUrl.trim());
    onClose();
  };

  return (
    <Modal visible={visible} animationType="slide" transparent onRequestClose={onClose}>
      <KeyboardAvoidingView
        behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
        style={styles.overlay}
      >
        <View style={[styles.modalCard, { backgroundColor: c.surface, borderColor: c.surfaceBorder }]}>
          {/* Header */}
          <View style={[styles.header, { borderBottomColor: c.surfaceBorder }]}>
            <View style={styles.headerTitleRow}>
              <Ionicons name="server-outline" size={20} color={c.primaryLight} />
              <Text style={[styles.headerTitle, { color: c.textPrimary }]}>Konfigurasi Server API</Text>
            </View>
            <TouchableOpacity onPress={onClose} style={styles.closeBtn}>
              <Ionicons name="close" size={22} color={c.textSecondary} />
            </TouchableOpacity>
          </View>

          <ScrollView style={styles.content} keyboardShouldPersistTaps="handled">
            <Text style={[styles.desc, { color: c.textSecondary }]}>
              Untuk mengakses sistem secara bersamaan dari 2 perangkat (iPhone & Android),
              arahkan URL API ke alamat IP komputer server yang berada di satu jaringan WiFi yang sama.
            </Text>

            {/* Input URL */}
            <Text style={[styles.inputLabel, { color: c.textSecondary }]}>Base URL REST API</Text>
            <View style={[styles.inputWrapper, { backgroundColor: c.inputBg, borderColor: c.inputBorder }]}>
              <TextInput
                style={[styles.input, { color: c.textPrimary }]}
                value={inputUrl}
                onChangeText={setInputUrl}
                placeholder="http://192.168.1.xxx:8000/api/v1"
                placeholderTextColor={c.textMuted}
                autoCapitalize="none"
                autoCorrect={false}
              />
            </View>

            {/* Quick Presets */}
            <Text style={styles.sectionSubtitle}>Pilihan Cepat (Presets):</Text>
            <View style={styles.presetsList}>
              {presets.map((p, idx) => (
                <TouchableOpacity
                  key={idx}
                  style={[
                    styles.presetItem,
                    inputUrl === p.url && styles.presetItemActive,
                  ]}
                  onPress={() => setInputUrl(p.url)}
                >
                  <Text style={[styles.presetLabel, inputUrl === p.url && styles.presetLabelActive]}>
                    {p.label}
                  </Text>
                  <Text style={styles.presetUrl} numberOfLines={1}>
                    {p.url}
                  </Text>
                </TouchableOpacity>
              ))}
            </View>

            {/* Test Result Indicator */}
            {testResult && (
              <View
                style={[
                  styles.testResultBox,
                  testResult.ok ? styles.testSuccess : styles.testFail,
                ]}
              >
                <Ionicons
                  name={testResult.ok ? 'checkmark-circle' : 'alert-circle'}
                  size={18}
                  color={testResult.ok ? colors.success : colors.danger}
                />
                <Text
                  style={[
                    styles.testResultText,
                    { color: testResult.ok ? colors.success : colors.danger },
                  ]}
                >
                  {testResult.ok
                    ? 'Koneksi Berhasil! Server siap digunakan.'
                    : `Gagal: ${testResult.error || 'Server tidak merespons.'}`}
                </Text>
              </View>
            )}

            {/* Action Buttons */}
            <View style={styles.btnRow}>
              <TouchableOpacity
                style={styles.testBtn}
                onPress={handleTest}
                disabled={testing}
              >
                {testing ? (
                  <ActivityIndicator size="small" color={colors.primaryLight} />
                ) : (
                  <>
                    <Ionicons name="pulse" size={16} color={colors.primaryLight} />
                    <Text style={styles.testBtnText}>Tes Sambungan</Text>
                  </>
                )}
              </TouchableOpacity>

              <TouchableOpacity style={styles.saveBtn} onPress={handleSave}>
                <Ionicons name="checkmark-sharp" size={18} color="#fff" />
                <Text style={styles.saveBtnText}>Simpan</Text>
              </TouchableOpacity>
            </View>
          </ScrollView>
        </View>
      </KeyboardAvoidingView>
    </Modal>
  );
}

const styles = StyleSheet.create({
  overlay: {
    flex: 1,
    backgroundColor: 'rgba(0, 0, 0, 0.75)',
    justifyContent: 'flex-end',
  },
  modalCard: {
    backgroundColor: colors.surface,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    maxHeight: '85%',
    paddingBottom: 24,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 20,
    paddingVertical: 18,
    borderBottomWidth: 1,
    borderBottomColor: colors.surfaceBorder,
  },
  headerTitleRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  headerTitle: {
    fontSize: 17,
    fontWeight: '700',
    color: colors.textPrimary,
  },
  closeBtn: {
    padding: 4,
  },
  content: {
    paddingHorizontal: 20,
    paddingTop: 16,
  },
  desc: {
    fontSize: 13,
    color: colors.textSecondary,
    lineHeight: 18,
    marginBottom: 16,
  },
  inputLabel: {
    fontSize: 13,
    fontWeight: '600',
    color: colors.textPrimary,
    marginBottom: 8,
  },
  inputWrapper: {
    backgroundColor: colors.inputBg,
    borderRadius: 10,
    borderWidth: 1,
    borderColor: colors.inputBorder,
    paddingHorizontal: 12,
    marginBottom: 16,
  },
  input: {
    color: colors.textPrimary,
    fontSize: 14,
    paddingVertical: 12,
  },
  sectionSubtitle: {
    fontSize: 12,
    fontWeight: '600',
    color: colors.textSecondary,
    marginBottom: 8,
    textTransform: 'uppercase',
    letterSpacing: 0.5,
  },
  presetsList: {
    gap: 8,
    marginBottom: 16,
  },
  presetItem: {
    backgroundColor: colors.surfaceCard,
    padding: 10,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: colors.surfaceBorder,
  },
  presetItemActive: {
    borderColor: colors.primary,
    backgroundColor: 'rgba(99, 102, 241, 0.1)',
  },
  presetLabel: {
    fontSize: 13,
    fontWeight: '600',
    color: colors.textPrimary,
  },
  presetLabelActive: {
    color: colors.primaryLight,
  },
  presetUrl: {
    fontSize: 11,
    color: colors.textMuted,
    marginTop: 2,
  },
  testResultBox: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    padding: 10,
    borderRadius: 8,
    marginBottom: 16,
    borderWidth: 1,
  },
  testSuccess: {
    backgroundColor: 'rgba(16, 185, 129, 0.12)',
    borderColor: 'rgba(16, 185, 129, 0.3)',
  },
  testFail: {
    backgroundColor: 'rgba(239, 68, 68, 0.12)',
    borderColor: 'rgba(239, 68, 68, 0.3)',
  },
  testResultText: {
    fontSize: 12,
    fontWeight: '500',
    flex: 1,
  },
  btnRow: {
    flexDirection: 'row',
    gap: 12,
    marginTop: 8,
    marginBottom: 20,
  },
  testBtn: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 6,
    paddingVertical: 12,
    borderRadius: 10,
    borderWidth: 1,
    borderColor: colors.primary,
    backgroundColor: 'rgba(99, 102, 241, 0.08)',
  },
  testBtnText: {
    color: colors.primaryLight,
    fontWeight: '600',
    fontSize: 14,
  },
  saveBtn: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 6,
    paddingVertical: 12,
    borderRadius: 10,
    backgroundColor: colors.primary,
  },
  saveBtnText: {
    color: '#fff',
    fontWeight: '700',
    fontSize: 14,
  },
});
