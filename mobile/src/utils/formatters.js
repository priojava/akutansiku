/**
 * Format number to Indonesian Rupiah (e.g. Rp 1.500.000)
 */
export function formatRupiah(val) {
  if (val === null || val === undefined || isNaN(val)) {
    return 'Rp 0';
  }
  const num = Math.round(Number(val));
  const isNeg = num < 0;
  const absNum = Math.abs(num);
  const formatted = absNum.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  return `${isNeg ? '-Rp ' : 'Rp '}${formatted}`;
}

/**
 * Format ISO date string or YYYY-MM-DD to readable Indonesian format
 */
export function formatDateIndo(dateStr) {
  if (!dateStr) return '-';
  try {
    const parts = dateStr.split('-');
    if (parts.length === 3) {
      const year = parts[0];
      const monthIdx = parseInt(parts[1], 10) - 1;
      const day = parseInt(parts[2], 10);
      const months = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
      ];
      return `${day} ${months[monthIdx] || ''} ${year}`;
    }
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'short',
      year: 'numeric'
    });
  } catch {
    return dateStr;
  }
}

/**
 * Clean numeric string from non-digits
 */
export function parseRawAmount(inputStr) {
  if (!inputStr) return 0;
  const clean = inputStr.toString().replace(/[^0-9]/g, '');
  return parseInt(clean, 10) || 0;
}
