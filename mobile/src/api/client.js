import AsyncStorage from '@react-native-async-storage/async-storage';
import { Platform } from 'react-native';

// Konfigurasi URL API Backend dari Environment Variable (Expo .env)
// Prioritas 1: EXPO_PUBLIC_API_URL dari file mobile/.env
// Prioritas 2: Server default production
export const DEFAULT_API_URL =
  (process.env.EXPO_PUBLIC_API_URL && process.env.EXPO_PUBLIC_API_URL.trim() !== '')
    ? process.env.EXPO_PUBLIC_API_URL.trim().replace(/\/+$/, '')
    : 'https://akutansiku.dayanatura.com/api/v1';

const STORAGE_KEY_API_URL = '@akuntansi_api_url';
const STORAGE_KEY_TOKEN = '@akuntansi_token';
const STORAGE_KEY_COMPANY_ID = '@akuntansi_company_id';

/**
 * Dapatkan API Base URL yang aktif.
 * Mengutamakan konfigurasi dari file .env (EXPO_PUBLIC_API_URL) agar aman dan terisolasi.
 */
export async function getBaseUrl() {
  if (process.env.EXPO_PUBLIC_API_URL && process.env.EXPO_PUBLIC_API_URL.trim() !== '') {
    return process.env.EXPO_PUBLIC_API_URL.trim().replace(/\/+$/, '');
  }

  try {
    const saved = await AsyncStorage.getItem(STORAGE_KEY_API_URL);
    if (saved && saved.trim() !== '') {
      return saved.trim().replace(/\/+$/, '');
    }
  } catch (e) {
    console.warn('Failed to read API URL from storage:', e);
  }
  return DEFAULT_API_URL;
}

/**
 * Save new API Base URL
 */
export async function setBaseUrl(newUrl) {
  const clean = newUrl.trim().replace(/\/+$/, '');
  await AsyncStorage.setItem(STORAGE_KEY_API_URL, clean);
  return clean;
}

/**
 * Auth token management
 */
export async function getAuthToken() {
  return await AsyncStorage.getItem(STORAGE_KEY_TOKEN);
}

export async function setAuthToken(token) {
  if (token) {
    await AsyncStorage.setItem(STORAGE_KEY_TOKEN, token);
  } else {
    await AsyncStorage.removeItem(STORAGE_KEY_TOKEN);
  }
}

/**
 * Active Company ID management
 */
export async function getStoredCompanyId() {
  return await AsyncStorage.getItem(STORAGE_KEY_COMPANY_ID);
}

export async function setStoredCompanyId(companyId) {
  if (companyId) {
    await AsyncStorage.setItem(STORAGE_KEY_COMPANY_ID, String(companyId));
  } else {
    await AsyncStorage.removeItem(STORAGE_KEY_COMPANY_ID);
  }
}

/**
 * Core HTTP Request Wrapper
 */
export async function apiRequest(endpoint, { method = 'GET', body = null, headers = {}, customUrl = null } = {}) {
  const baseUrl = customUrl || (await getBaseUrl());
  const token = await getAuthToken();
  const companyId = await getStoredCompanyId();

  const url = `${baseUrl}${endpoint.startsWith('/') ? endpoint : `/${endpoint}`}`;

  const requestHeaders = {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    ...headers,
  };

  if (token) {
    requestHeaders['Authorization'] = `Bearer ${token}`;
  }

  if (companyId) {
    requestHeaders['X-Company-Id'] = String(companyId);
  }

  const config = {
    method,
    headers: requestHeaders,
  };

  if (body && (method === 'POST' || method === 'PUT' || method === 'PATCH')) {
    config.body = typeof body === 'string' ? body : JSON.stringify(body);
  }

  try {
    const response = await fetch(url, config);
    const contentType = response.headers.get('content-type') || '';
    
    let responseData;
    if (contentType.includes('application/json')) {
      responseData = await response.json();
    } else {
      const text = await response.text();
      try {
        responseData = JSON.parse(text);
      } catch {
        responseData = { message: text || `HTTP ${response.status}` };
      }
    }

    if (!response.ok) {
      let errorMessage = responseData.message || `Request failed with status ${response.status}`;
      if (responseData.errors) {
        const firstErrorKey = Object.keys(responseData.errors)[0];
        if (firstErrorKey && responseData.errors[firstErrorKey].length > 0) {
          errorMessage = responseData.errors[firstErrorKey][0];
        }
      }
      const error = new Error(errorMessage);
      error.status = response.status;
      error.data = responseData;
      throw error;
    }

    return responseData;
  } catch (error) {
    if (error.name === 'TypeError' && error.message.includes('Network request failed')) {
      const netErr = new Error(
        `Tidak dapat terhubung ke server (${baseUrl}). Pastikan server Laravel aktif dan HP berada di jaringan WiFi yang sama.`
      );
      netErr.isNetworkError = true;
      throw netErr;
    }
    throw error;
  }
}

/**
 * Quick ping test to verify server reachability
 */
export async function testConnection(testUrl) {
  try {
    const target = testUrl.trim().replace(/\/+$/, '');
    const res = await fetch(`${target}/docs`, {
      method: 'GET',
      headers: { 'Accept': 'text/html,application/json' },
    });
    return { ok: res.status < 500, status: res.status };
  } catch (err) {
    return { ok: false, error: err.message };
  }
}
