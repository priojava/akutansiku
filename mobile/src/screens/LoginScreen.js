import React, { useState, useEffect, useMemo } from 'react';
import {
  View,
  Text,
  Image,
  TextInput,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
  ScrollView,
  Alert,
  Linking,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '../context/AuthContext';
import { useTheme } from '../context/ThemeContext';
import { authApi } from '../api/authApi';

export default function LoginScreen() {
  const { login, register, loginWithToken, apiUrl, devicePlatform } = useAuth();
  const { isDark, colors: c, toggleTheme } = useTheme();

  // Mode: 'login' | 'register' | 'forgot'
  const [authMode, setAuthMode] = useState('login');

  // Login form state
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);

  // Forgot password form state
  const [forgotEmail, setForgotEmail] = useState('');
  const [forgotToken, setForgotToken] = useState('');
  const [forgotNewPassword, setForgotNewPassword] = useState('');
  const [forgotConfirmPassword, setForgotConfirmPassword] = useState('');
  const [forgotShowPassword, setForgotShowPassword] = useState(false);
  const [forgotShowConfirmPassword, setForgotShowConfirmPassword] = useState(false);
  const [forgotCodeSent, setForgotCodeSent] = useState(false);
  const [forgotSuccessMessage, setForgotSuccessMessage] = useState('');

  // Register form state (Sesuai form pendaftaran website)
  const [regCompanyName, setRegCompanyName] = useState('');
  const [regCity, setRegCity] = useState('Bekasi');
  const [regPhone, setRegPhone] = useState('');
  const [regName, setRegName] = useState('');
  const [regEmail, setRegEmail] = useState('');
  const [regPassword, setRegPassword] = useState('');
  const [regPasswordConfirmation, setRegPasswordConfirmation] = useState('');
  const [regShowPassword, setRegShowPassword] = useState(false);
  const [regShowConfirmPassword, setRegShowConfirmPassword] = useState(false);

  // Loading & Error states
  const [loading, setLoading] = useState(false);
  const [loadingType, setLoadingType] = useState(''); // 'login', 'register', 'admin', 'akuntan', 'google'
  const [errorMessage, setErrorMessage] = useState('');

  const isIOS = Platform.OS === 'ios';
  const styles = useMemo(() => getStyles(c, isDark), [c, isDark]);

  // Deep Link listener for Google OAuth return (Sanctum token)
  useEffect(() => {
    const handleDeepLink = async (event) => {
      if (!event?.url) return;
      try {
        const match = event.url.match(/[?&]token=([^&]+)/);
        if (match && match[1]) {
          const receivedToken = decodeURIComponent(match[1]);
          setLoading(true);
          await loginWithToken(receivedToken);
        }
      } catch (err) {
        console.warn('Deep link authentication error:', err);
      } finally {
        setLoading(false);
      }
    };

    const subscription = Linking.addEventListener('url', handleDeepLink);
    Linking.getInitialURL().then((url) => {
      if (url) handleDeepLink({ url });
    });

    return () => subscription.remove();
  }, [loginWithToken]);

  // 1. Submit Login Manual
  const handleLogin = async (overrideEmail, overridePassword) => {
    const targetEmail = (overrideEmail !== undefined ? overrideEmail : email).trim();
    const targetPassword = overridePassword !== undefined ? overridePassword : password;

    if (!targetEmail || !targetPassword) {
      setErrorMessage('Harap isi email dan kata sandi.');
      return;
    }

    setLoading(true);
    setErrorMessage('');

    try {
      await login(targetEmail, targetPassword);
    } catch (err) {
      const msg = err.message || 'Login gagal. Periksa kembali akun Anda.';
      setErrorMessage(msg);
      Alert.alert('Gagal Masuk', msg);
    } finally {
      setLoading(false);
      setLoadingType('');
    }
  };

  // 2. Submit Register Manual (Form Lengkap)
  const handleRegister = async () => {
    if (!regCompanyName.trim()) {
      setErrorMessage('Harap isi Nama Perusahaan / Usaha.');
      return;
    }
    if (!regName.trim()) {
      setErrorMessage('Harap isi Nama Lengkap Anda.');
      return;
    }
    if (!regEmail.trim()) {
      setErrorMessage('Harap isi Email Login.');
      return;
    }
    if (!regPassword || regPassword.length < 6) {
      setErrorMessage('Kata sandi minimal 6 karakter.');
      return;
    }
    if (regPassword !== regPasswordConfirmation) {
      setErrorMessage('Konfirmasi password tidak cocok.');
      return;
    }

    setLoading(true);
    setErrorMessage('');
    setLoadingType('register');

    try {
      await register({
        name: regName.trim(),
        email: regEmail.trim(),
        password: regPassword,
        company_name: regCompanyName.trim(),
        city: regCity.trim() || 'Bekasi',
        phone: regPhone.trim(),
      });
      Alert.alert('Sukses', 'Pendaftaran berhasil! Akun Anda siap digunakan.');
    } catch (err) {
      const msg = err.message || 'Pendaftaran gagal. Periksa kembali data Anda.';
      setErrorMessage(msg);
      Alert.alert('Gagal Mendaftar', msg);
    } finally {
      setLoading(false);
      setLoadingType('');
    }
  };

  // 3. Masuk / Daftar via Google OAuth Resmi (Langsung ke Google Accounts)
  const handleGoogleOAuth = async () => {
    try {
      setLoadingType('google');
      const serverBase = apiUrl.replace(/\/api\/v1\/?$/, '');
      const googleAuthUrl = `${serverBase}/auth/google?from=mobile`;

      const canOpen = await Linking.canOpenURL(googleAuthUrl);
      if (canOpen) {
        await Linking.openURL(googleAuthUrl);
      } else {
        await Linking.openURL(`${serverBase}/auth/google`);
      }

      Alert.alert(
        'Membuka Akun Google',
        'Browser sedang membuka halaman login Google resmi. Silakan pilih akun Gmail Anda untuk melanjutkan.',
        [{ text: 'Mengerti', style: 'default' }]
      );
    } catch (err) {
      Alert.alert(
        'Gagal Membuka Google',
        'Tidak dapat membuka browser. Pastikan koneksi server atau browser HP aktif.'
      );
    } finally {
      setLoadingType('');
    }
  };

  // 4. Quick Login Akun Uji Coba Demo (Admin & Akuntan)
  const handleQuickLogin = async (roleEmail, type) => {
    setEmail(roleEmail);
    setPassword('password123');
    setLoadingType(type);
    await handleLogin(roleEmail, 'password123');
  };

  // 5. Kirim Kode Reset Password (OTP 6-Digit via Email)
  const handleSendForgotCode = async () => {
    const targetEmail = forgotEmail.trim();
    if (!targetEmail) {
      setErrorMessage('Harap isi alamat email Anda.');
      return;
    }

    setLoading(true);
    setErrorMessage('');
    setLoadingType('forgot_send');

    try {
      const res = await authApi.forgotPassword(targetEmail);
      setForgotCodeSent(true);
      setForgotSuccessMessage(res.message || 'Kode verifikasi telah dikirim ke email Anda.');
      if (res.token_debug) {
        setForgotToken(res.token_debug);
      }
      Alert.alert(
        'Kode Verifikasi Terkirim',
        'Kode 6-digit dan link reset telah dikirim ke ' + targetEmail + '. Silakan periksa kotak masuk atau spam email Anda.'
      );
    } catch (err) {
      const msg = err.message || 'Gagal mengirim kode reset. Pastikan email terdaftar.';
      setErrorMessage(msg);
      Alert.alert('Gagal Mengirim', msg);
    } finally {
      setLoading(false);
      setLoadingType('');
    }
  };

  // 6. Verifikasi Kode OTP & Simpan Password Baru
  const handleResetPassword = async () => {
    const targetEmail = forgotEmail.trim();
    const token = forgotToken.trim();

    if (!targetEmail) {
      setErrorMessage('Harap isi alamat email.');
      return;
    }
    if (!token) {
      setErrorMessage('Harap isi kode verifikasi 6-digit dari email.');
      return;
    }
    if (!forgotNewPassword || forgotNewPassword.length < 6) {
      setErrorMessage('Kata sandi baru minimal 6 karakter.');
      return;
    }
    if (forgotNewPassword !== forgotConfirmPassword) {
      setErrorMessage('Konfirmasi kata sandi baru tidak cocok.');
      return;
    }

    setLoading(true);
    setErrorMessage('');
    setLoadingType('forgot_reset');

    try {
      await authApi.resetPassword({
        email: targetEmail,
        token: token,
        password: forgotNewPassword,
        password_confirmation: forgotConfirmPassword,
      });

      Alert.alert(
        'Berhasil Diperbarui',
        'Kata sandi Anda berhasil diperbarui! Silakan masuk dengan kata sandi baru.',
        [
          {
            text: 'Masuk Sekarang',
            onPress: () => {
              setEmail(targetEmail);
              setPassword(forgotNewPassword);
              setAuthMode('login');
              setForgotCodeSent(false);
              setForgotToken('');
              setForgotNewPassword('');
              setForgotConfirmPassword('');
              setForgotSuccessMessage('');
            },
          },
        ]
      );
    } catch (err) {
      const msg = err.message || 'Gagal mereset kata sandi. Periksa kembali kode verifikasi.';
      setErrorMessage(msg);
      Alert.alert('Gagal Mereset', msg);
    } finally {
      setLoading(false);
      setLoadingType('');
    }
  };

  return (
    <KeyboardAvoidingView
      behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
      style={styles.container}
    >
      <ScrollView
        contentContainerStyle={styles.scrollContent}
        keyboardShouldPersistTaps="handled"
        showsVerticalScrollIndicator={false}
      >
        {/* Top Control Bar: Theme Toggle */}
        <View style={styles.topControlRow}>
          <View />
          <TouchableOpacity
            style={styles.themeToggleBtn}
            onPress={toggleTheme}
            activeOpacity={0.7}
          >
            <Ionicons
              name={isDark ? 'sunny' : 'moon'}
              size={15}
              color={isDark ? '#F59E0B' : '#6366F1'}
            />
            <Text style={styles.themeToggleText}>
              {isDark ? 'Tema Terang' : 'Tema Gelap'}
            </Text>
          </TouchableOpacity>
        </View>

        {/* Brand / Logo Header */}
        <View style={styles.brandHeader}>
          <View style={[styles.logoCircle, { backgroundColor: isDark ? 'rgba(26, 37, 60, 0.85)' : '#FFFFFF' }]}>
            <Image
              source={require('../../assets/icon.png')}
              style={styles.logoImage}
              resizeMode="contain"
            />
          </View>
          <Text style={styles.appTitle}>Akuntansiku Cloud</Text>
          <Text style={styles.appTagline}>Sistem Pembukuan & Keuangan Multi-Tenant</Text>
        </View>

        {/* Mode Switcher Tabs: [Masuk ke Akun] | [Daftar Klien Baru] */}
        <View style={styles.authTabSwitch}>
          <TouchableOpacity
            style={[styles.authTabBtn, authMode === 'login' && styles.authTabBtnActive]}
            onPress={() => {
              setErrorMessage('');
              setAuthMode('login');
            }}
            activeOpacity={0.7}
          >
            <Ionicons
              name="log-in-outline"
              size={16}
              color={authMode === 'login' ? c.primary : c.textMuted}
            />
            <Text style={[styles.authTabBtnText, authMode === 'login' && styles.authTabBtnTextActive]}>
              Masuk ke Akun
            </Text>
          </TouchableOpacity>

          <TouchableOpacity
            style={[styles.authTabBtn, authMode === 'register' && styles.authTabBtnActive]}
            onPress={() => {
              setErrorMessage('');
              setAuthMode('register');
            }}
            activeOpacity={0.7}
          >
            <Ionicons
              name="person-add-outline"
              size={16}
              color={authMode === 'register' ? c.primary : c.textMuted}
            />
            <Text style={[styles.authTabBtnText, authMode === 'register' && styles.authTabBtnTextActive]}>
              Daftar Klien Baru
            </Text>
          </TouchableOpacity>

          {authMode === 'forgot' && (
            <TouchableOpacity
              style={[styles.authTabBtn, styles.authTabBtnActive]}
              activeOpacity={0.7}
            >
              <Ionicons
                name="key-outline"
                size={16}
                color={c.primary}
              />
              <Text style={[styles.authTabBtnText, styles.authTabBtnTextActive]}>
                Lupa Sandi
              </Text>
            </TouchableOpacity>
          )}
        </View>

        {/* Error Notification Box */}
        {errorMessage !== '' && (
          <View style={styles.errorBox}>
            <Ionicons name="alert-circle" size={18} color={c.danger} />
            <Text style={styles.errorText}>{errorMessage}</Text>
          </View>
        )}

        {/* ========================================================================= */}
        {/* VIEW 1: FORM PENDAFTARAN KLIEN BARU (REGISTER - SESUAI SCREENSHOT WEB)   */}
        {/* ========================================================================= */}
        {authMode === 'register' && (
          <View style={styles.card}>
            {/* Header Badge */}
            <View style={styles.cardHeaderRow}>
              <View style={{ flex: 1 }}>
                <Text style={styles.cardTitle}>Form Pendaftaran Klien Baru</Text>
                <Text style={styles.cardSubtitle}>Inisialisasi akun pemilik & perusahaan Anda</Text>
              </View>
              <View style={styles.trialBadge}>
                <Text style={styles.trialBadgeText}>TRIAL 60 HARI</Text>
              </View>
            </View>

            {/* Tombol Google: Daftar Cepat dengan Akun Google */}
            <TouchableOpacity
              style={styles.googleBigBtn}
              onPress={handleGoogleOAuth}
              disabled={loading}
              activeOpacity={0.8}
            >
              <View style={styles.googleIconBox}>
                <Ionicons name="logo-google" size={18} color="#EA4335" />
              </View>
              <Text style={styles.googleBigBtnText}>Daftar Cepat dengan Akun Google</Text>
            </TouchableOpacity>

            {/* Divider: ATAU ISI FORM MANUAL */}
            <View style={styles.orDividerRow}>
              <View style={styles.dividerLine} />
              <Text style={styles.dividerText}>ATAU ISI FORM MANUAL</Text>
              <View style={styles.dividerLine} />
            </View>

            {/* BAGIAN 1: DATA UNIT BISNIS / USAHA */}
            <View style={styles.sectionBox}>
              <Text style={styles.sectionBoxTitle}>1. DATA UNIT BISNIS / USAHA</Text>

              <Text style={styles.fieldLabel}>
                Nama Perusahaan / Usaha <Text style={{ color: c.danger }}>*</Text>
              </Text>
              <View style={styles.inputWrapper}>
                <Ionicons name="business-outline" size={18} color={c.textMuted} style={styles.inputIcon} />
                <TextInput
                  style={styles.input}
                  value={regCompanyName}
                  onChangeText={setRegCompanyName}
                  placeholder="Contoh: TOKO SEMBAKO TAJI / Dapur Mantap"
                  placeholderTextColor={c.textMuted}
                />
              </View>

              {/* Grid 2 Kolom: Kota Domisili & No. Telepon */}
              <View style={styles.twoColRow}>
                <View style={{ flex: 1, marginRight: 8 }}>
                  <Text style={styles.fieldLabel}>Kota Domisili</Text>
                  <View style={styles.inputWrapper}>
                    <TextInput
                      style={styles.input}
                      value={regCity}
                      onChangeText={setRegCity}
                      placeholder="Bekasi"
                      placeholderTextColor={c.textMuted}
                    />
                  </View>
                </View>

                <View style={{ flex: 1, marginLeft: 8 }}>
                  <Text style={styles.fieldLabel}>No. WhatsApp / Telepon</Text>
                  <View style={styles.inputWrapper}>
                    <TextInput
                      style={styles.input}
                      value={regPhone}
                      onChangeText={setRegPhone}
                      placeholder="Contoh: 08123456789"
                      placeholderTextColor={c.textMuted}
                      keyboardType="phone-pad"
                    />
                  </View>
                </View>
              </View>
            </View>

            {/* BAGIAN 2: DATA PEMILIK AKUN (OWNER) */}
            <View style={styles.sectionBox}>
              <Text style={styles.sectionBoxTitle}>2. DATA PEMILIK AKUN (OWNER)</Text>

              <Text style={styles.fieldLabel}>
                Nama Lengkap Anda <Text style={{ color: c.danger }}>*</Text>
              </Text>
              <View style={styles.inputWrapper}>
                <Ionicons name="person-outline" size={18} color={c.textMuted} style={styles.inputIcon} />
                <TextInput
                  style={styles.input}
                  value={regName}
                  onChangeText={setRegName}
                  placeholder="Contoh: Ahmad Suprianto"
                  placeholderTextColor={c.textMuted}
                />
              </View>

              <Text style={styles.fieldLabel}>
                Email Login <Text style={{ color: c.danger }}>*</Text>
              </Text>
              <View style={styles.inputWrapper}>
                <Ionicons name="mail-outline" size={18} color={c.textMuted} style={styles.inputIcon} />
                <TextInput
                  style={styles.input}
                  value={regEmail}
                  onChangeText={setRegEmail}
                  placeholder="Contoh: owner@tokotaji.com"
                  placeholderTextColor={c.textMuted}
                  keyboardType="email-address"
                  autoCapitalize="none"
                />
              </View>

              {/* Grid 2 Kolom: Password & Ulangi Password */}
              <View style={styles.twoColRow}>
                <View style={{ flex: 1, marginRight: 8 }}>
                  <Text style={styles.fieldLabel}>
                    Password <Text style={{ color: c.danger }}>*</Text>
                  </Text>
                  <View style={styles.inputWrapper}>
                    <TextInput
                      style={styles.input}
                      value={regPassword}
                      onChangeText={setRegPassword}
                      placeholder="Minimal 6 karakter"
                      placeholderTextColor={c.textMuted}
                      secureTextEntry={!regShowPassword}
                    />
                    <TouchableOpacity
                      onPress={() => setRegShowPassword(!regShowPassword)}
                      style={styles.eyeBtn}
                    >
                      <Ionicons
                        name={regShowPassword ? 'eye-off-outline' : 'eye-outline'}
                        size={16}
                        color={c.textMuted}
                      />
                    </TouchableOpacity>
                  </View>
                </View>

                <View style={{ flex: 1, marginLeft: 8 }}>
                  <Text style={styles.fieldLabel}>
                    Ulangi Password <Text style={{ color: c.danger }}>*</Text>
                  </Text>
                  <View style={styles.inputWrapper}>
                    <TextInput
                      style={styles.input}
                      value={regPasswordConfirmation}
                      onChangeText={setRegPasswordConfirmation}
                      placeholder="Konfirmasi password"
                      placeholderTextColor={c.textMuted}
                      secureTextEntry={!regShowConfirmPassword}
                    />
                    <TouchableOpacity
                      onPress={() => setRegShowConfirmPassword(!regShowConfirmPassword)}
                      style={styles.eyeBtn}
                    >
                      <Ionicons
                        name={regShowConfirmPassword ? 'eye-off-outline' : 'eye-outline'}
                        size={16}
                        color={c.textMuted}
                      />
                    </TouchableOpacity>
                  </View>
                </View>
              </View>
            </View>

            {/* Tombol Submit Pendaftaran */}
            <TouchableOpacity
              style={[styles.submitRegisterBtn, loading && styles.submitBtnDisabled]}
              onPress={handleRegister}
              disabled={loading}
              activeOpacity={0.8}
            >
              {loading && loadingType === 'register' ? (
                <ActivityIndicator color="#fff" size="small" />
              ) : (
                <>
                  <Ionicons name="rocket" size={18} color="#FBBF24" />
                  <Text style={styles.submitRegisterBtnText}>Daftar & Mulai Trial 60 Hari Gratis</Text>
                </>
              )}
            </TouchableOpacity>

            {/* Footer Switcher */}
            <TouchableOpacity
              style={styles.switchModeLink}
              onPress={() => setAuthMode('login')}
              activeOpacity={0.7}
            >
              <Text style={styles.switchModeText}>
                Sudah memiliki akun? <Text style={styles.switchModeHighlight}>Masuk di Sini →</Text>
              </Text>
            </TouchableOpacity>
          </View>
        )}

        {/* ========================================================================= */}
        {/* VIEW 2: FORM LOGIN (MASUK KE AKUN)                                       */}
        {/* ========================================================================= */}
        {authMode === 'login' && (
          <View style={styles.card}>
            <Text style={styles.cardTitle}>Masuk ke Akun Anda</Text>
            <Text style={styles.cardSubtitle}>Gunakan email terdaftar atau akun Google</Text>

            {/* Tombol Google: Masuk Cepat dengan Akun Google */}
            <TouchableOpacity
              style={styles.googleBigBtn}
              onPress={handleGoogleOAuth}
              disabled={loading}
              activeOpacity={0.8}
            >
              <View style={styles.googleIconBox}>
                <Ionicons name="logo-google" size={18} color="#EA4335" />
              </View>
              <Text style={styles.googleBigBtnText}>Masuk Cepat dengan Akun Google</Text>
            </TouchableOpacity>

            {/* Divider: ATAU DENGAN EMAIL & PASSWORD */}
            <View style={styles.orDividerRow}>
              <View style={styles.dividerLine} />
              <Text style={styles.dividerText}>ATAU DENGAN EMAIL & PASSWORD</Text>
              <View style={styles.dividerLine} />
            </View>

            {/* Email Input */}
            <Text style={styles.fieldLabel}>Alamat Email</Text>
            <View style={styles.inputWrapper}>
              <Ionicons name="mail-outline" size={18} color={c.textMuted} style={styles.inputIcon} />
              <TextInput
                style={styles.input}
                value={email}
                onChangeText={setEmail}
                placeholder="@gmail.com"
                placeholderTextColor={c.textMuted}
                keyboardType="email-address"
                autoCapitalize="none"
              />
            </View>

            {/* Password Input */}
            <View style={styles.fieldLabelRow}>
              <Text style={styles.fieldLabel}>Kata Sandi</Text>
              <TouchableOpacity
                onPress={() => {
                  setErrorMessage('');
                  setForgotEmail(email);
                  setForgotCodeSent(false);
                  setForgotSuccessMessage('');
                  setAuthMode('forgot');
                }}
                activeOpacity={0.7}
              >
                <Text style={styles.forgotPasswordText}>Lupa Password?</Text>
              </TouchableOpacity>
            </View>
            <View style={styles.inputWrapper}>
              <Ionicons name="lock-closed-outline" size={18} color={c.textMuted} style={styles.inputIcon} />
              <TextInput
                style={styles.input}
                value={password}
                onChangeText={setPassword}
                placeholder="••••••••"
                placeholderTextColor={c.textMuted}
                secureTextEntry={!showPassword}
              />
              <TouchableOpacity
                onPress={() => setShowPassword(!showPassword)}
                style={styles.eyeBtn}
              >
                <Ionicons
                  name={showPassword ? 'eye-off-outline' : 'eye-outline'}
                  size={18}
                  color={c.textMuted}
                />
              </TouchableOpacity>
            </View>

            {/* Tombol Masuk */}
            <TouchableOpacity
              style={[styles.submitBtn, loading && loadingType === 'regular' && styles.submitBtnDisabled]}
              onPress={() => {
                setLoadingType('regular');
                handleLogin();
              }}
              disabled={loading}
              activeOpacity={0.8}
            >
              {loading && loadingType === 'regular' ? (
                <ActivityIndicator color="#fff" size="small" />
              ) : (
                <>
                  <Text style={styles.submitBtnText}>Masuk Sekarang</Text>
                  <Ionicons name="arrow-forward" size={18} color="#fff" />
                </>
              )}
            </TouchableOpacity>

            {/* Akun Pengujian Demo (1-Klik Langsung Masuk) */}
            <View style={styles.quickFillSection}>
              <View style={styles.quickFillHeader}>
                <Ionicons name="flash" size={14} color="#F59E0B" />
                <Text style={styles.quickFillTitle}>AKUN PENGUJIAN CEPAT</Text>
              </View>

              <View style={styles.quickFillGrid}>
                <TouchableOpacity
                  style={[
                    styles.quickAccountCard,
                    loadingType === 'admin' && styles.quickAccountCardActive,
                  ]}
                  onPress={() => handleQuickLogin('admin@dapurgemoy.com', 'admin')}
                  disabled={loading}
                  activeOpacity={0.7}
                >
                  <View style={[styles.quickAccountIconCircle, { backgroundColor: 'rgba(245, 158, 11, 0.15)' }]}>
                    <Text style={styles.quickEmoji}>👑</Text>
                  </View>
                  <View style={styles.quickAccountTextWrap}>
                    <Text style={styles.quickAccountRole}>Admin / Owner</Text>
                    <Text style={styles.quickAccountEmail} numberOfLines={1}>admin@dapurgemoy.com</Text>
                  </View>
                  <Ionicons name="chevron-forward" size={16} color={c.textMuted} />
                </TouchableOpacity>

                <TouchableOpacity
                  style={[
                    styles.quickAccountCard,
                    loadingType === 'akuntan' && styles.quickAccountCardActive,
                  ]}
                  onPress={() => handleQuickLogin('akuntan@dapurgemoy.com', 'akuntan')}
                  disabled={loading}
                  activeOpacity={0.7}
                >
                  <View style={[styles.quickAccountIconCircle, { backgroundColor: 'rgba(56, 189, 248, 0.15)' }]}>
                    <Text style={styles.quickEmoji}>📊</Text>
                  </View>
                  <View style={styles.quickAccountTextWrap}>
                    <Text style={styles.quickAccountRole}>Akuntan</Text>
                    <Text style={styles.quickAccountEmail} numberOfLines={1}>akuntan@dapurgemoy.com</Text>
                  </View>
                  <Ionicons name="chevron-forward" size={16} color={c.textMuted} />
                </TouchableOpacity>
              </View>
            </View>

            {/* Footer Switcher */}
            <TouchableOpacity
              style={styles.switchModeLink}
              onPress={() => setAuthMode('register')}
              activeOpacity={0.7}
            >
              <Text style={styles.switchModeText}>
                Belum memiliki akun? <Text style={styles.switchModeHighlight}>Daftar Klien Baru di Sini →</Text>
              </Text>
            </TouchableOpacity>
          </View>
        )}

        {/* ========================================================================= */}
        {/* VIEW 3: FORM LUPA & RESET PASSWORD (DIKIRIM KE EMAIL)                     */}
        {/* ========================================================================= */}
        {authMode === 'forgot' && (
          <View style={styles.card}>
            {/* Top Back Row */}
            <TouchableOpacity
              style={styles.backToLoginBtn}
              onPress={() => {
                setErrorMessage('');
                setAuthMode('login');
              }}
              activeOpacity={0.7}
            >
              <Ionicons name="arrow-back" size={16} color={c.primaryLight} />
              <Text style={styles.backToLoginText}>Kembali ke Halaman Masuk</Text>
            </TouchableOpacity>

            <View style={styles.cardHeaderRow}>
              <View style={{ flex: 1 }}>
                <Text style={styles.cardTitle}>Reset Kata Sandi Akun</Text>
                <Text style={styles.cardSubtitle}>
                  {!forgotCodeSent
                    ? 'Masukkan email Anda untuk menerima kode verifikasi 6-digit & link reset.'
                    : 'Kode telah dikirim. Masukkan kode verifikasi 6-digit & kata sandi baru Anda.'}
                </Text>
              </View>
            </View>

            {/* Email Input */}
            <Text style={styles.fieldLabel}>
              Alamat Email Terdaftar <Text style={{ color: c.danger }}>*</Text>
            </Text>
            <View style={styles.inputWrapper}>
              <Ionicons name="mail-outline" size={18} color={c.textMuted} style={styles.inputIcon} />
              <TextInput
                style={styles.input}
                value={forgotEmail}
                onChangeText={setForgotEmail}
                placeholder="nama_email@gmail.com"
                placeholderTextColor={c.textMuted}
                keyboardType="email-address"
                autoCapitalize="none"
              />
            </View>

            {/* Tombol Kirim Kode OTP via Email */}
            <TouchableOpacity
              style={[
                styles.submitBtn,
                forgotCodeSent && {
                  backgroundColor: isDark ? c.surfaceHighlight : '#EEF2FF',
                  borderColor: c.primaryLight,
                  borderWidth: 1,
                },
                loading && loadingType === 'forgot_send' && styles.submitBtnDisabled,
              ]}
              onPress={handleSendForgotCode}
              disabled={loading}
              activeOpacity={0.8}
            >
              {loading && loadingType === 'forgot_send' ? (
                <ActivityIndicator color={forgotCodeSent ? c.primaryLight : '#fff'} size="small" />
              ) : (
                <>
                  <Ionicons
                    name={forgotCodeSent ? 'refresh-outline' : 'paper-plane-outline'}
                    size={16}
                    color={forgotCodeSent ? c.primaryLight : '#fff'}
                  />
                  <Text style={[styles.submitBtnText, forgotCodeSent && { color: c.primaryLight }]}>
                    {forgotCodeSent ? 'Kirim Ulang Kode ke Email' : 'Kirim Kode Verifikasi ke Email'}
                  </Text>
                </>
              )}
            </TouchableOpacity>

            {/* Banner Konfirmasi Kode Berhasil Dikirim */}
            {forgotCodeSent && (
              <View style={styles.otpNoticeBox}>
                <Ionicons name="checkmark-circle" size={20} color={c.income} />
                <View style={{ flex: 1 }}>
                  <Text style={styles.otpNoticeTitle}>Kode Verifikasi Terkirim!</Text>
                  <Text style={styles.otpNoticeText}>
                    Silakan periksa kotak masuk atau spam email {forgotEmail}. Masukkan kode 6-digit di bawah ini:
                  </Text>
                </View>
              </View>
            )}

            {/* Form Input Kode & Password Baru (Tampil setelah kode dikirim) */}
            {forgotCodeSent && (
              <View style={{ marginTop: 10 }}>
                {/* Kode Verifikasi 6-Digit */}
                <Text style={styles.fieldLabel}>
                  Kode Verifikasi 6-Digit (Token) <Text style={{ color: c.danger }}>*</Text>
                </Text>
                <View style={[styles.inputWrapper, { borderColor: c.primaryLight }]}>
                  <Ionicons name="key-outline" size={18} color={c.primaryLight} style={styles.inputIcon} />
                  <TextInput
                    style={[styles.input, { fontWeight: '700', letterSpacing: 2, color: c.primaryLight }]}
                    value={forgotToken}
                    onChangeText={setForgotToken}
                    placeholder="Contoh: 123456"
                    placeholderTextColor={c.textMuted}
                    keyboardType="number-pad"
                    maxLength={10}
                  />
                </View>

                {/* Kata Sandi Baru */}
                <Text style={styles.fieldLabel}>
                  Kata Sandi Baru <Text style={{ color: c.danger }}>*</Text>
                </Text>
                <View style={styles.inputWrapper}>
                  <Ionicons name="lock-closed-outline" size={18} color={c.textMuted} style={styles.inputIcon} />
                  <TextInput
                    style={styles.input}
                    value={forgotNewPassword}
                    onChangeText={setForgotNewPassword}
                    placeholder="Minimal 6 karakter"
                    placeholderTextColor={c.textMuted}
                    secureTextEntry={!forgotShowPassword}
                  />
                  <TouchableOpacity
                    onPress={() => setForgotShowPassword(!forgotShowPassword)}
                    style={styles.eyeBtn}
                  >
                    <Ionicons
                      name={forgotShowPassword ? 'eye-off-outline' : 'eye-outline'}
                      size={18}
                      color={c.textMuted}
                    />
                  </TouchableOpacity>
                </View>

                {/* Konfirmasi Kata Sandi Baru */}
                <Text style={styles.fieldLabel}>
                  Ulangi Kata Sandi Baru <Text style={{ color: c.danger }}>*</Text>
                </Text>
                <View style={styles.inputWrapper}>
                  <Ionicons name="lock-closed-outline" size={18} color={c.textMuted} style={styles.inputIcon} />
                  <TextInput
                    style={styles.input}
                    value={forgotConfirmPassword}
                    onChangeText={setForgotConfirmPassword}
                    placeholder="Ulangi kata sandi baru"
                    placeholderTextColor={c.textMuted}
                    secureTextEntry={!forgotShowConfirmPassword}
                  />
                  <TouchableOpacity
                    onPress={() => setForgotShowConfirmPassword(!forgotShowConfirmPassword)}
                    style={styles.eyeBtn}
                  >
                    <Ionicons
                      name={forgotShowConfirmPassword ? 'eye-off-outline' : 'eye-outline'}
                      size={18}
                      color={c.textMuted}
                    />
                  </TouchableOpacity>
                </View>

                {/* Tombol Simpan Password Baru */}
                <TouchableOpacity
                  style={[styles.submitRegisterBtn, loading && loadingType === 'forgot_reset' && styles.submitBtnDisabled]}
                  onPress={handleResetPassword}
                  disabled={loading}
                  activeOpacity={0.8}
                >
                  {loading && loadingType === 'forgot_reset' ? (
                    <ActivityIndicator color="#fff" size="small" />
                  ) : (
                    <>
                      <Ionicons name="checkmark-circle" size={18} color="#fff" />
                      <Text style={styles.submitRegisterBtnText}>Simpan & Perbarui Kata Sandi</Text>
                    </>
                  )}
                </TouchableOpacity>
              </View>
            )}

            {/* Footer Back Link */}
            <TouchableOpacity
              style={styles.switchModeLink}
              onPress={() => {
                setErrorMessage('');
                setAuthMode('login');
              }}
              activeOpacity={0.7}
            >
              <Text style={styles.switchModeText}>
                Sudah ingat kata sandi Anda? <Text style={styles.switchModeHighlight}>Masuk Sekarang →</Text>
              </Text>
            </TouchableOpacity>
          </View>
        )}

      </ScrollView>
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
      flexGrow: 1,
      paddingHorizontal: 20,
      paddingTop: Platform.OS === 'ios' ? 44 : 28,
      paddingBottom: 28,
      justifyContent: 'center',
    },
    topControlRow: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'space-between',
      marginBottom: 16,
    },
    platformBadge: {
      flexDirection: 'row',
      alignItems: 'center',
      paddingHorizontal: 10,
      paddingVertical: 5,
      borderRadius: 14,
      gap: 5,
    },
    iosBadge: {
      backgroundColor: 'rgba(14, 165, 233, 0.12)',
      borderWidth: 1,
      borderColor: 'rgba(14, 165, 233, 0.25)',
    },
    androidBadge: {
      backgroundColor: 'rgba(34, 197, 94, 0.12)',
      borderWidth: 1,
      borderColor: 'rgba(34, 197, 94, 0.25)',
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
    themeToggleBtn: {
      flexDirection: 'row',
      alignItems: 'center',
      gap: 6,
      paddingHorizontal: 12,
      paddingVertical: 6,
      borderRadius: 14,
      backgroundColor: colors.surfaceHighlight,
      borderWidth: 1,
      borderColor: colors.surfaceBorder,
    },
    themeToggleText: {
      fontSize: 11,
      fontWeight: '600',
      color: colors.textPrimary,
    },
    brandHeader: {
      alignItems: 'center',
      marginBottom: 16,
    },
    logoCircle: {
      width: 76,
      height: 76,
      borderRadius: 24,
      backgroundColor: isDark ? colors.surfaceHighlight : '#EEF2FF',
      alignItems: 'center',
      justifyContent: 'center',
      borderWidth: 1.5,
      borderColor: isDark ? 'rgba(255, 255, 255, 0.12)' : '#C7D2FE',
      marginBottom: 10,
      shadowColor: colors.primary,
      shadowOffset: { width: 0, height: 6 },
      shadowOpacity: 0.25,
      shadowRadius: 12,
      elevation: 6,
      overflow: 'hidden',
    },
    logoImage: {
      width: 62,
      height: 62,
      borderRadius: 16,
    },
    appTitle: {
      fontSize: 22,
      fontWeight: '800',
      color: colors.textPrimary,
      letterSpacing: -0.5,
    },
    appTagline: {
      fontSize: 12,
      color: colors.textSecondary,
      marginTop: 2,
    },
    authTabSwitch: {
      flexDirection: 'row',
      backgroundColor: isDark ? colors.surfaceHighlight : '#F1F5F9',
      borderRadius: 14,
      padding: 4,
      marginBottom: 14,
      borderWidth: 1,
      borderColor: colors.surfaceBorder,
    },
    authTabBtn: {
      flex: 1,
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'center',
      gap: 6,
      paddingVertical: 9,
      borderRadius: 10,
    },
    authTabBtnActive: {
      backgroundColor: isDark ? colors.surfaceCard : '#FFFFFF',
      shadowColor: '#000',
      shadowOffset: { width: 0, height: 2 },
      shadowOpacity: 0.1,
      shadowRadius: 3,
      elevation: 2,
    },
    authTabBtnText: {
      fontSize: 12,
      fontWeight: '600',
      color: colors.textMuted,
    },
    authTabBtnTextActive: {
      color: colors.primary,
      fontWeight: '800',
    },
    card: {
      backgroundColor: colors.surfaceCard,
      borderRadius: 22,
      padding: 20,
      borderWidth: 1,
      borderColor: colors.surfaceBorder,
      shadowColor: '#000',
      shadowOffset: { width: 0, height: 4 },
      shadowOpacity: 0.15,
      shadowRadius: 12,
      elevation: 4,
      marginBottom: 14,
    },
    cardHeaderRow: {
      flexDirection: 'row',
      alignItems: 'flex-start',
      justifyContent: 'space-between',
      marginBottom: 14,
    },
    cardTitle: {
      fontSize: 17,
      fontWeight: '800',
      color: colors.textPrimary,
      letterSpacing: -0.3,
    },
    cardSubtitle: {
      fontSize: 12,
      color: colors.textSecondary,
      marginTop: 2,
      marginBottom: 12,
    },
    trialBadge: {
      backgroundColor: 'rgba(16, 185, 129, 0.12)',
      paddingHorizontal: 8,
      paddingVertical: 4,
      borderRadius: 8,
      borderWidth: 1,
      borderColor: 'rgba(16, 185, 129, 0.3)',
    },
    trialBadgeText: {
      fontSize: 10,
      fontWeight: '800',
      color: colors.income,
    },
    googleBigBtn: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'center',
      gap: 10,
      backgroundColor: isDark ? colors.surfaceHighlight : '#FFFFFF',
      borderWidth: 1.5,
      borderColor: isDark ? colors.surfaceBorderLight : '#CBD5E1',
      paddingVertical: 12,
      paddingHorizontal: 16,
      borderRadius: 14,
      shadowColor: '#000',
      shadowOffset: { width: 0, height: 1 },
      shadowOpacity: 0.05,
      shadowRadius: 2,
      elevation: 1,
    },
    googleIconBox: {
      width: 24,
      height: 24,
      alignItems: 'center',
      justifyContent: 'center',
    },
    googleBigBtnText: {
      fontSize: 13,
      fontWeight: '700',
      color: colors.textPrimary,
    },
    orDividerRow: {
      flexDirection: 'row',
      alignItems: 'center',
      marginVertical: 14,
      gap: 8,
    },
    dividerLine: {
      flex: 1,
      height: 1,
      backgroundColor: colors.surfaceBorder,
    },
    dividerText: {
      fontSize: 10,
      fontWeight: '800',
      color: colors.textMuted,
      letterSpacing: 0.6,
    },
    sectionBox: {
      backgroundColor: isDark ? colors.surfaceHighlight : '#F8FAFC',
      borderRadius: 14,
      padding: 12,
      borderWidth: 1,
      borderColor: colors.surfaceBorder,
      marginBottom: 12,
    },
    sectionBoxTitle: {
      fontSize: 10,
      fontWeight: '800',
      color: colors.primary,
      letterSpacing: 0.8,
      marginBottom: 10,
    },
    twoColRow: {
      flexDirection: 'row',
      alignItems: 'center',
    },
    fieldLabel: {
      fontSize: 11,
      fontWeight: '700',
      color: colors.textPrimary,
      marginBottom: 5,
      marginTop: 6,
    },
    fieldLabelRow: {
      flexDirection: 'row',
      justifyContent: 'space-between',
      alignItems: 'center',
      marginBottom: 5,
      marginTop: 6,
    },
    forgotPasswordText: {
      fontSize: 11,
      fontWeight: '700',
      color: colors.primaryLight,
    },
    backToLoginBtn: {
      flexDirection: 'row',
      alignItems: 'center',
      gap: 6,
      marginBottom: 12,
    },
    backToLoginText: {
      fontSize: 12,
      fontWeight: '700',
      color: colors.primaryLight,
    },
    otpNoticeBox: {
      flexDirection: 'row',
      alignItems: 'flex-start',
      gap: 10,
      backgroundColor: 'rgba(16, 185, 129, 0.12)',
      borderWidth: 1,
      borderColor: 'rgba(16, 185, 129, 0.25)',
      borderRadius: 12,
      padding: 12,
      marginTop: 14,
    },
    otpNoticeTitle: {
      fontSize: 12,
      fontWeight: '800',
      color: colors.income,
      marginBottom: 2,
    },
    otpNoticeText: {
      fontSize: 11,
      color: colors.textSecondary,
      lineHeight: 16,
    },
    inputWrapper: {
      flexDirection: 'row',
      alignItems: 'center',
      backgroundColor: isDark ? colors.inputBg : '#FFFFFF',
      borderWidth: 1,
      borderColor: colors.inputBorder,
      borderRadius: 10,
      paddingHorizontal: 12,
      height: 44,
      marginBottom: 4,
    },
    inputIcon: {
      marginRight: 8,
    },
    input: {
      flex: 1,
      height: '100%',
      color: colors.textPrimary,
      fontSize: 12.5,
    },
    eyeBtn: {
      padding: 6,
    },
    submitRegisterBtn: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'center',
      gap: 8,
      backgroundColor: colors.primary,
      paddingVertical: 13,
      borderRadius: 14,
      marginTop: 8,
      shadowColor: colors.primary,
      shadowOffset: { width: 0, height: 4 },
      shadowOpacity: 0.35,
      shadowRadius: 8,
      elevation: 4,
    },
    submitRegisterBtnText: {
      color: '#FFFFFF',
      fontSize: 13,
      fontWeight: '800',
    },
    submitBtn: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'center',
      gap: 8,
      backgroundColor: colors.primary,
      paddingVertical: 13,
      borderRadius: 14,
      marginTop: 10,
      shadowColor: colors.primary,
      shadowOffset: { width: 0, height: 4 },
      shadowOpacity: 0.35,
      shadowRadius: 8,
      elevation: 4,
    },
    submitBtnText: {
      color: '#FFFFFF',
      fontSize: 13.5,
      fontWeight: '800',
    },
    submitBtnDisabled: {
      opacity: 0.6,
    },
    switchModeLink: {
      alignItems: 'center',
      marginTop: 14,
      paddingVertical: 4,
    },
    switchModeText: {
      fontSize: 12,
      color: colors.textSecondary,
    },
    switchModeHighlight: {
      fontWeight: '800',
      color: colors.primary,
    },
    errorBox: {
      flexDirection: 'row',
      alignItems: 'center',
      backgroundColor: 'rgba(239, 68, 68, 0.12)',
      borderWidth: 1,
      borderColor: 'rgba(239, 68, 68, 0.25)',
      borderRadius: 10,
      padding: 10,
      marginBottom: 12,
      gap: 8,
    },
    errorText: {
      color: colors.danger,
      fontSize: 12,
      fontWeight: '600',
      flex: 1,
    },
    quickFillSection: {
      marginTop: 18,
      paddingTop: 14,
      borderTopWidth: 1,
      borderTopColor: colors.surfaceBorder,
    },
    quickFillHeader: {
      flexDirection: 'row',
      alignItems: 'center',
      gap: 5,
      marginBottom: 10,
    },
    quickFillTitle: {
      fontSize: 10.5,
      fontWeight: '800',
      color: '#F59E0B',
      letterSpacing: 0.6,
    },
    quickFillGrid: {
      gap: 8,
    },
    quickAccountCard: {
      flexDirection: 'row',
      alignItems: 'center',
      backgroundColor: isDark ? colors.surfaceHighlight : '#F8FAFC',
      padding: 10,
      borderRadius: 12,
      borderWidth: 1,
      borderColor: colors.surfaceBorder,
      gap: 10,
    },
    quickAccountCardActive: {
      borderColor: colors.primary,
      backgroundColor: isDark ? 'rgba(99, 102, 241, 0.1)' : '#EEF2FF',
    },
    quickAccountIconCircle: {
      width: 32,
      height: 32,
      borderRadius: 10,
      alignItems: 'center',
      justifyContent: 'center',
    },
    quickEmoji: {
      fontSize: 15,
    },
    quickAccountTextWrap: {
      flex: 1,
    },
    quickAccountRole: {
      fontSize: 12,
      fontWeight: '700',
      color: colors.textPrimary,
    },
    quickAccountEmail: {
      fontSize: 10.5,
      color: colors.textSecondary,
    },
    serverConfigBar: {
      flexDirection: 'row',
      alignItems: 'center',
      justifyContent: 'center',
      gap: 8,
      paddingVertical: 10,
      paddingHorizontal: 14,
      borderRadius: 12,
      backgroundColor: colors.surfaceCard,
      borderWidth: 1,
      borderColor: colors.surfaceBorder,
    },
    serverConfigText: {
      fontSize: 11,
      color: colors.textSecondary,
      maxWidth: 240,
    },
  });
