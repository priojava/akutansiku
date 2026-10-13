import { apiRequest } from './client';
import { Platform } from 'react-native';

export const authApi = {
  /**
   * Register a new company and owner account
   */
  async register({ name, email, password, company_name, city, phone }) {
    return await apiRequest('/auth/register', {
      method: 'POST',
      body: {
        name,
        email,
        password,
        company_name,
        city,
        phone,
      },
    });
  },

  /**
   * Login with email and password, specifying device name for multi-device Sanctum support
   */
  async login(email, password, customDeviceName = null) {
    const defaultDeviceName = Platform.select({
      ios: 'iPhone Mobile App',
      android: 'Android Mobile App',
      default: 'Mobile Device',
    });

    const response = await apiRequest('/auth/login', {
      method: 'POST',
      body: {
        email,
        password,
        device_name: customDeviceName || defaultDeviceName,
      },
    });
    return response;
  },

  /**
   * Login or Register via Google SSO
   */
  async loginWithGoogle({ email, name, google_id, avatar, customDeviceName = null }) {
    const defaultDeviceName = Platform.select({
      ios: 'iPhone Google SSO',
      android: 'Android Google SSO',
      default: 'Mobile Google SSO',
    });

    const response = await apiRequest('/auth/google', {
      method: 'POST',
      body: {
        email,
        name,
        google_id,
        avatar,
        device_name: customDeviceName || defaultDeviceName,
      },
    });
    return response;
  },

  /**
   * Get current authenticated user details and accessible companies
   */
  async me() {
    return await apiRequest('/auth/me', { method: 'GET' });
  },

  /**
   * Revoke current device token (Logout from this specific device)
   */
  async logout() {
    try {
      return await apiRequest('/auth/logout', { method: 'POST' });
    } catch (e) {
      // Even if network fails, logout will proceed locally
      return { status: 'success' };
    }
  },

  /**
   * Request password reset code (6-digit OTP & email link)
   */
  async forgotPassword(email) {
    return await apiRequest('/auth/forgot-password', {
      method: 'POST',
      body: { email: email.trim() },
    });
  },

  /**
   * Reset password using 6-digit OTP token and new password
   */
  async resetPassword({ email, token, password, password_confirmation }) {
    return await apiRequest('/auth/reset-password', {
      method: 'POST',
      body: {
        email: email.trim(),
        token: token.trim(),
        password,
        password_confirmation,
      },
    });
  },
};
