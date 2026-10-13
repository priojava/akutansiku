import React, { createContext, useContext, useState, useEffect } from 'react';
import { Platform } from 'react-native';
import AsyncStorage from '@react-native-async-storage/async-storage';
import {
  getBaseUrl,
  setBaseUrl,
  getAuthToken,
  setAuthToken,
  setStoredCompanyId,
  getStoredCompanyId
} from '../api/client';
import { authApi } from '../api/authApi';

const defaultAuthContext = {
  user: null,
  token: null,
  activeCompany: null,
  accessibleCompanies: [],
  apiUrl: '',
  isLoading: false,
  devicePlatform: Platform.OS === 'ios' ? 'iPhone (iOS)' : 'Android',
  login: async () => {},
  loginWithGoogle: async () => {},
  register: async () => {},
  loginWithToken: async () => {},
  logout: async () => {},
  switchCompany: async () => {},
  updateApiUrl: async () => {},
};

const AuthContext = createContext(defaultAuthContext);

const STORAGE_KEY_USER = '@akuntansi_user';
const STORAGE_KEY_ACTIVE_COMPANY = '@akuntansi_active_company';
const STORAGE_KEY_COMPANIES = '@akuntansi_companies';

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [token, setToken] = useState(null);
  const [activeCompany, setActiveCompany] = useState(null);
  const [accessibleCompanies, setAccessibleCompanies] = useState([]);
  const [apiUrl, setApiUrlState] = useState('');
  const [isLoading, setIsLoading] = useState(true);

  const devicePlatform = Platform.OS === 'ios' ? 'iPhone (iOS)' : 'Android';

  // Load initial credentials and settings on app startup
  useEffect(() => {
    async function loadInitialState() {
      try {
        const [savedUrl, savedToken, savedUserStr, savedCompanyStr, savedCompaniesStr] = await Promise.all([
          getBaseUrl(),
          getAuthToken(),
          AsyncStorage.getItem(STORAGE_KEY_USER),
          AsyncStorage.getItem(STORAGE_KEY_ACTIVE_COMPANY),
          AsyncStorage.getItem(STORAGE_KEY_COMPANIES),
        ]);

        setApiUrlState(savedUrl);
        setToken(savedToken);

        if (savedUserStr) {
          try { setUser(JSON.parse(savedUserStr)); } catch {}
        }
        if (savedCompanyStr) {
          try { setActiveCompany(JSON.parse(savedCompanyStr)); } catch {}
        }
        if (savedCompaniesStr) {
          try { setAccessibleCompanies(JSON.parse(savedCompaniesStr)); } catch {}
        }

        // Validate token with server in background if token exists
        if (savedToken) {
          authApi.me()
            .then(res => {
              if (res && res.user) {
                setUser(res.user);
                AsyncStorage.setItem(STORAGE_KEY_USER, JSON.stringify(res.user));
              }
              if (res && res.active_company) {
                setActiveCompany(res.active_company);
                AsyncStorage.setItem(STORAGE_KEY_ACTIVE_COMPANY, JSON.stringify(res.active_company));
                setStoredCompanyId(res.active_company.id);
              } else if (res && res.accessible_companies && res.accessible_companies.length > 0) {
                setActiveCompany(res.accessible_companies[0]);
                AsyncStorage.setItem(STORAGE_KEY_ACTIVE_COMPANY, JSON.stringify(res.accessible_companies[0]));
                setStoredCompanyId(res.accessible_companies[0].id);
              }
              if (res && res.accessible_companies) {
                setAccessibleCompanies(res.accessible_companies);
                AsyncStorage.setItem(STORAGE_KEY_COMPANIES, JSON.stringify(res.accessible_companies));
              }
            })
            .catch(err => {
              // If token is invalid (401), clear session
              if (err.status === 401) {
                handleLogoutLocally();
              }
            });
        }
      } catch (err) {
        console.warn('Error loading initial auth state:', err);
      } finally {
        setIsLoading(false);
      }
    }

    loadInitialState();
  }, []);

  const handleLogoutLocally = async () => {
    setToken(null);
    setUser(null);
    setActiveCompany(null);
    setAccessibleCompanies([]);
    await Promise.all([
      setAuthToken(null),
      setStoredCompanyId(null),
      AsyncStorage.removeItem(STORAGE_KEY_USER),
      AsyncStorage.removeItem(STORAGE_KEY_ACTIVE_COMPANY),
      AsyncStorage.removeItem(STORAGE_KEY_COMPANIES),
    ]);
  };

  const login = async (email, password) => {
    const res = await authApi.login(email, password, `${devicePlatform} Client`);
    if (res.status === 'success' && res.token) {
      setToken(res.token);
      setUser(res.user);
      setActiveCompany(res.active_company);
      setAccessibleCompanies(res.accessible_companies || []);

      await Promise.all([
        setAuthToken(res.token),
        AsyncStorage.setItem(STORAGE_KEY_USER, JSON.stringify(res.user)),
        res.active_company ? AsyncStorage.setItem(STORAGE_KEY_ACTIVE_COMPANY, JSON.stringify(res.active_company)) : Promise.resolve(),
        res.active_company ? setStoredCompanyId(res.active_company.id) : Promise.resolve(),
        res.accessible_companies ? AsyncStorage.setItem(STORAGE_KEY_COMPANIES, JSON.stringify(res.accessible_companies)) : Promise.resolve(),
      ]);

      return res;
    }
    throw new Error(res.message || 'Login gagal.');
  };

  const loginWithGoogle = async (googleData) => {
    const res = await authApi.loginWithGoogle({
      ...googleData,
      customDeviceName: `${devicePlatform} Client`,
    });
    if (res.status === 'success' && res.token) {
      setToken(res.token);
      setUser(res.user);
      setActiveCompany(res.active_company);
      setAccessibleCompanies(res.accessible_companies || []);

      await Promise.all([
        setAuthToken(res.token),
        AsyncStorage.setItem(STORAGE_KEY_USER, JSON.stringify(res.user)),
        res.active_company ? AsyncStorage.setItem(STORAGE_KEY_ACTIVE_COMPANY, JSON.stringify(res.active_company)) : Promise.resolve(),
        res.active_company ? setStoredCompanyId(res.active_company.id) : Promise.resolve(),
        res.accessible_companies ? AsyncStorage.setItem(STORAGE_KEY_COMPANIES, JSON.stringify(res.accessible_companies)) : Promise.resolve(),
      ]);

      return res;
    }
    throw new Error(res.message || 'Login Google gagal.');
  };

  const register = async (registerData) => {
    const res = await authApi.register(registerData);
    if (res.status === 'success' && res.token) {
      setToken(res.token);
      setUser(res.user);
      setActiveCompany(res.active_company);
      setAccessibleCompanies(res.accessible_companies || []);

      await Promise.all([
        setAuthToken(res.token),
        AsyncStorage.setItem(STORAGE_KEY_USER, JSON.stringify(res.user)),
        res.active_company ? AsyncStorage.setItem(STORAGE_KEY_ACTIVE_COMPANY, JSON.stringify(res.active_company)) : Promise.resolve(),
        res.active_company ? setStoredCompanyId(res.active_company.id) : Promise.resolve(),
        res.accessible_companies ? AsyncStorage.setItem(STORAGE_KEY_COMPANIES, JSON.stringify(res.accessible_companies)) : Promise.resolve(),
      ]);

      return res;
    }
    throw new Error(res.message || 'Pendaftaran akun gagal.');
  };

  const loginWithToken = async (receivedToken) => {
    if (!receivedToken) return;
    setToken(receivedToken);
    await setAuthToken(receivedToken);
    try {
      const res = await authApi.me();
      if (res && res.user) {
        setUser(res.user);
        await AsyncStorage.setItem(STORAGE_KEY_USER, JSON.stringify(res.user));
      }
      if (res && res.active_company) {
        setActiveCompany(res.active_company);
        await AsyncStorage.setItem(STORAGE_KEY_ACTIVE_COMPANY, JSON.stringify(res.active_company));
        await setStoredCompanyId(res.active_company.id);
      } else if (res && res.accessible_companies && res.accessible_companies.length > 0) {
        setActiveCompany(res.accessible_companies[0]);
        await AsyncStorage.setItem(STORAGE_KEY_ACTIVE_COMPANY, JSON.stringify(res.accessible_companies[0]));
        await setStoredCompanyId(res.accessible_companies[0].id);
      }
      if (res && res.accessible_companies) {
        setAccessibleCompanies(res.accessible_companies);
        await AsyncStorage.setItem(STORAGE_KEY_COMPANIES, JSON.stringify(res.accessible_companies));
      }
      return res;
    } catch (e) {
      console.warn('Failed to fetch user with token:', e);
    }
  };

  const logout = async () => {
    try {
      await authApi.logout();
    } catch {}
    await handleLogoutLocally();
  };

  const switchCompany = async (company) => {
    setActiveCompany(company);
    await Promise.all([
      AsyncStorage.setItem(STORAGE_KEY_ACTIVE_COMPANY, JSON.stringify(company)),
      setStoredCompanyId(company.id),
    ]);
  };

  const updateApiUrl = async (newUrl) => {
    const saved = await setBaseUrl(newUrl);
    setApiUrlState(saved);
    return saved;
  };

  const value = {
    user,
    token,
    activeCompany,
    accessibleCompanies,
    apiUrl,
    isLoading,
    devicePlatform,
    login,
    loginWithGoogle,
    register,
    loginWithToken,
    logout,
    switchCompany,
    updateApiUrl,
  };

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  const context = useContext(AuthContext);
  return context || defaultAuthContext;
}
