import { apiRequest } from './client';

export const subscriptionApi = {
  /**
   * Ambil daftar paket langganan dan status kuota saat ini
   */
  async getSubscriptionPlans() {
    return await apiRequest('/subscription/plans');
  },

  /**
   * Buat tagihan langganan dan minta URL checkout Midtrans / Xendit
   * @param {{ plan_name: 'standard' | 'premium', duration_months: number, payment_method: 'midtrans' | 'xendit' }} data
   */
  async renewSubscription(data) {
    return await apiRequest('/subscription/renew', {
      method: 'POST',
      body: data,
    });
  },

  /**
   * Cek status pembayaran invoice tertentu
   * @param {number} invoiceId
   */
  async checkInvoiceStatus(invoiceId) {
    return await apiRequest(`/subscription/invoices/${invoiceId}/status`);
  },
};
